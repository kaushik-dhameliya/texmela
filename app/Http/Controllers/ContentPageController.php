<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class ContentPageController
{
    public function __invoke(string $page): Response
    {
        $pages = [
            'terms' => [
                'eyebrow' => 'TEXMELA MARKETPLACE',
                'title' => 'Terms of service.',
                'intro' => 'Clear rules help artists, vendors and buyers create with confidence.',
                'sections' => [
                    ['title' => 'Using TexMela', 'body' => 'TexMela is a marketplace for digital embroidery designs. Buyers receive a personal, non-transferable licence to use purchased files in their own creative work.'],
                    ['title' => 'Vendor responsibilities', 'body' => 'Vendors must upload original work, accurate descriptions and files that they have the right to sell. Designs and vendor accounts may be paused while a review is in progress.'],
                    ['title' => 'Accounts and payments', 'body' => 'Keep your account and payout information accurate. Payments are processed through the configured payment gateway and marketplace commissions are calculated before vendor earnings are credited.'],
                ],
            ],
            'privacy' => [
                'eyebrow' => 'YOUR DATA, RESPECTED',
                'title' => 'Privacy policy.',
                'intro' => 'We collect only the information needed to run accounts, payments, reviews and downloads.',
                'sections' => [
                    ['title' => 'Information we use', 'body' => 'Account details, purchase records, vendor verification details and technical information are used to provide the marketplace, prevent abuse and support users.'],
                    ['title' => 'Sensitive documents', 'body' => 'KYC and bank documents are stored privately and are available only to authorised marketplace staff for verification and payout processing.'],
                    ['title' => 'Your choices', 'body' => 'Contact us to request an account correction or ask questions about your data. We do not sell personal information to third parties.'],
                ],
            ],
            'licensing' => [
                'eyebrow' => 'TEXMELA LICENSING',
                'title' => 'Licensing & usage.',
                'intro' => 'Your purchase gives you a clear, practical licence to use the embroidery file while the original creator keeps ownership of the design.',
                'sections' => [
                    [
                        'title' => 'What your purchase includes',
                        'body' => 'After a successful payment, you may download the purchased digital file and use it to create finished physical products for yourself or for your customers, unless the listing says otherwise.',
                    ],
                    [
                        'title' => 'What you may not do',
                        'items' => [
                            'Resell, share, gift, sublicense or redistribute the original digital file.',
                            'Upload the file to a file-sharing service, marketplace, group or public download page.',
                            'Claim the digital design as your own or remove the creator attribution from the listing.',
                            'Bundle the raw file with another digital product or make it available for download with a physical product.',
                        ],
                    ],
                    [
                        'title' => 'Physical products and commercial use',
                        'body' => 'You may sell physical items made with the file, including embroidered garments, home goods and accessories. The licence covers the finished physical item only, not the source file. A stricter licence shown on a specific listing will apply to that design.',
                    ],
                    [
                        'title' => 'Creator ownership',
                        'body' => 'The vendor retains copyright and all intellectual-property rights in the design. Buying a file does not transfer copyright or give permission to modify and redistribute the digital source as a new product.',
                    ],
                    [
                        'title' => 'Copyright and reporting',
                        'body' => 'Only upload work you own or are authorised to sell. If you believe a listing infringes your rights, email support@texmela.com with the listing URL, order details and evidence so our team can review it.',
                    ],
                    [
                        'title' => 'Downloads and backups',
                        'body' => 'Downloads become available after payment is successfully confirmed. Keep a personal backup of files you purchase. If a download is missing or corrupted, contact support with your order number and we will investigate.',
                    ],
                    [
                        'title' => 'Questions',
                        'body' => 'support@texmela.com',
                    ],
                ],
            ],            'refund-policy' => [
                'eyebrow' => 'PAYMENT SUPPORT',
                'title' => 'Refund policy.',
                'intro' => 'Digital files are delivered immediately, so every request is reviewed carefully and fairly.',
                'sections' => [
                    ['title' => 'When to contact us', 'body' => 'Contact support if a payment was captured but a download is unavailable, a file is corrupted, or the wrong transaction was charged. Include your order number.'],
                    ['title' => 'Review process', 'body' => 'We verify the payment and download history before approving a refund. Approved refunds are sent through the original payment method when the gateway supports it.'],
                    ['title' => 'Vendor earnings', 'body' => 'When a refund is approved, the related vendor and marketplace ledger entries are reconciled so balances and financial history remain accurate.'],
                ],
            ],
            'contact' => [
                'eyebrow' => 'WE ARE HERE TO HELP',
                'title' => 'Talk to our team.',
                'intro' => 'Questions about a design, payment, KYC review or payout? Send us the details and we will route it to the right team.',
                'sections' => [
                    ['title' => 'Buyer support', 'body' => 'For payment or download help, include your order number and the email used at checkout.'],
                    ['title' => 'Vendor support', 'body' => 'For KYC, design review or withdrawal questions, include your store name and the relevant submission or request status.'],
                    ['title' => 'Email', 'body' => 'support@texmela.com'],
                ],
            ],
        ];

        abort_unless(isset($pages[$page]), 404);

        return Inertia::render('InfoPage', ['page' => [...$pages[$page], 'slug' => $page]]);
    }
}
