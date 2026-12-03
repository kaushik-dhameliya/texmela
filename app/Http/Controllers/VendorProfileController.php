<?php

namespace App\Http\Controllers;

use App\Models\KycDocument;
use App\Models\User;
use Filament\Notifications\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class VendorProfileController
{
    public function edit(Request $request)
    {
        abort_unless($request->user()->hasRole('vendor'), 403);

        $profile = $request->user()->vendorProfile;
        $isLocked = (bool) ($profile?->kyc_status === 'approved' && ! $profile?->profile_unlocked);

        return Inertia::render('Vendor/ProfileEdit', [
            'profile' => $profile,
            'latestKyc' => $profile?->kycDocuments()->latest()->first(),
            'isLocked' => $isLocked,
        ]);
    }

    public function requestUnlock(Request $request)
    {
        $user = $request->user();
        abort_unless($user->hasRole('vendor'), 403);

        $profile = $user->vendorProfile;
        abort_unless($profile, 404);

        if ($profile->kyc_status !== 'approved' || $profile->profile_unlocked) {
            return back()->with('success', 'Your profile is already editable.');
        }

        if ($profile->unlock_requested_at) {
            return back()->with('success', 'Your unlock request is already pending with the admin team.');
        }

        $profile->update(['unlock_requested_at' => now()]);

        $admins = User::all()->filter(fn (User $admin): bool => $admin->can('manage vendors'));
        foreach ($admins as $admin) {
            if ($admin->email) {
                Mail::raw(
                    $user->name.' requested an unlock for the KYC-approved vendor profile. Please review and unlock it from the admin panel.',
                    function ($message) use ($admin): void {
                        $message->to($admin->email)->subject('Vendor profile unlock request');
                    },
                );
            }
        }

        if ($admins->isNotEmpty()) {
            Notification::make()
                ->title('Vendor profile unlock request')
                ->body($user->name.' requested permission to edit the approved KYC profile.')
                ->warning()
                ->sendToDatabase($admins);
        }

        return back()->with('success', 'Unlock request sent to the admin team.');
    }

    public function update(Request $request)
    {
        $user = $request->user();
        abort_unless($user->hasRole('vendor'), 403);
        $profile = $user->vendorProfile ?? $user->vendorProfile()->create(['store_name' => $user->name, 'slug' => Str::slug($user->name).'-'.$user->id]);
        if ($profile->kyc_status === 'approved' && ! $profile->profile_unlocked) {
            return back()->withErrors(['message' => 'Your KYC-approved profile is locked. Request an admin unlock before making changes.']);
        }

        $latestKyc = $profile->kycDocuments()->latest()->first();
        $existingKyc = (bool) $latestKyc;
        $documentRequired = (! $existingKyc || $profile->kyc_status === 'rejected');
        $data = $request->validate(['store_name' => 'required|string|max:120', 'bio' => 'nullable|string|max:1000', 'phone' => 'required|string|max:30', 'pan_number' => 'required|string|max:20', 'gst_number' => 'nullable|string|max:30', 'bank_account_name' => 'required|string|max:120', 'bank_account_number' => 'required|string|max:40', 'bank_ifsc' => 'required|string|max:20', 'bank_name' => 'required|string|max:120', 'document_type' => ['required', Rule::in(['pan', 'aadhaar', 'gst', 'bank_proof'])], 'document_number' => 'required|string|max:80', 'document_file' => ($documentRequired ? 'required|' : 'nullable|').'file|mimes:pdf,jpg,jpeg,png|max:5120']);

        $kycChanged = collect([
            'pan_number',
            'gst_number',
            'bank_account_name',
            'bank_account_number',
            'bank_ifsc',
            'bank_name',
        ])->contains(fn (string $field): bool => (string) $profile->{$field} !== (string) ($data[$field] ?? ''));

        $kycChanged = $kycChanged
            || (string) ($latestKyc?->document_type ?? '') !== (string) $data['document_type']
            || (string) ($latestKyc?->document_number ?? '') !== (string) $data['document_number']
            || $request->hasFile('document_file');

        $profileData = collect($data)->except(['document_type', 'document_number', 'document_file'])->all();
        $profileData['status'] = 'pending';
        $profileData['profile_unlocked'] = false;
        $profileData['unlock_requested_at'] = null;

        if ($kycChanged) {
            $profileData['kyc_status'] = 'pending';
            $profileData['review_note'] = null;
        }

        $profile->update($profileData);

        if ($kycChanged && ! $request->hasFile('document_file') && $latestKyc) {
            $latestKyc->update([
                'document_type' => $data['document_type'],
                'document_number' => $data['document_number'],
                'status' => 'pending',
                'review_note' => null,
                'reviewed_at' => null,
            ]);
        }
        if ($request->hasFile('document_file')) {
            $path = $request->file('document_file')->store('kyc', 'private');
            $document = KycDocument::create([
                'vendor_id' => $user->id,
                'document_type' => $data['document_type'],
                'document_number' => $data['document_number'],
                'file_path' => $path,
                'status' => 'pending',
            ]);

            $admins = User::all()->filter(fn (User $admin): bool => $admin->can('manage vendors'));
            if ($admins->isNotEmpty()) {
                Notification::make()
                    ->title('New KYC request')
                    ->body($user->name.' submitted a KYC document for verification.')
                    ->warning()
                    ->sendToDatabase($admins);
            }
        }

        if ($kycChanged && ! $request->hasFile('document_file')) {
            $admins = User::all()->filter(fn (User $admin): bool => $admin->can('manage vendors'));
            if ($admins->isNotEmpty()) {
                Notification::make()
                    ->title('KYC details changed')
                    ->body($user->name.' changed KYC or bank details and submitted them for review.')
                    ->warning()
                    ->sendToDatabase($admins);
            }
        }

        return redirect('/dashboard')->with(
            'success',
            $kycChanged ? 'KYC details submitted for admin review.' : 'Payout profile updated successfully.',
        );
    }
}
