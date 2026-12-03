<script setup>
import DashboardSidebar from '../../Components/DashboardSidebar.vue'
import { useForm } from '@inertiajs/vue3'
import { ArrowLeft, FileArchive, FilePenLine, ImagePlus } from 'lucide-vue-next'

const props = defineProps({ categories: Array, design: Object, areas: Array, formats: Array })
const editing = !!props.design

const form = useForm({
    title: props.design?.title || '',
    design_code: props.design?.design_code || '',
    category_id: props.design?.category_id || '',
    area: props.design?.area || '',
    needle_count: props.design?.needle_count || '',
    supported_formats: props.design?.supported_formats || [],
    details: props.design?.details || props.design?.description || '',
    price: props.design?.price || '',
    cover_image: null,
    gallery_images: [],
    archive_file: null,
    files: [],
})

const fileSize = (file) => {
    if (!file?.size) return ''

    const units = ['B', 'KB', 'MB', 'GB']
    let size = file.size
    let unitIndex = 0

    while (size >= 1024 && unitIndex < units.length - 1) {
        size /= 1024
        unitIndex += 1
    }

    return `${size.toFixed(size >= 10 || unitIndex === 0 ? 0 : 1)} ${units[unitIndex]}`
}

const setCoverImage = (event) => { form.cover_image = event.target.files?.[0] || null }
const setGalleryImages = (event) => { form.gallery_images = [...(event.target.files || [])] }
const setArchiveFile = (event) => { form.archive_file = event.target.files?.[0] || null }
const setFiles = (event) => { form.files = [...event.target.files] }
const submit = () => form.post(editing ? '/vendor/designs/' + props.design.slug : '/vendor/designs', { forceFormData: true })
</script>

<template>
    <div class="dashboard-shell">
        <DashboardSidebar role="vendor" current="upload" />
        <main class="dashboard-main narrow">
            <div class="dash-top">
                <div>
                    <div class="eyebrow">{{ editing ? 'MANAGE YOUR COLLECTION' : 'ADD TO YOUR COLLECTION' }}</div>
                    <h1>{{ editing ? 'Edit your' : 'Upload a new' }} <em>design.</em></h1>
                    <p class="muted">Add complete embroidery specifications. Your submission will be reviewed before it goes live.</p>
                </div>
            </div>

            <form class="upload-form design-upload-form" @submit.prevent="submit">
                <div class="form-section-heading"><span>01</span><div><h3>Design information</h3><p>Tell buyers exactly what they are getting.</p></div></div>
                <div class="form-grid">
                    <label>Design name<input v-model="form.title" placeholder="e.g. Saffron Garden Set" /><small v-if="form.errors.title" class="form-error">{{ form.errors.title }}</small></label>
                    <label>Design code<input v-model="form.design_code" placeholder="e.g. ST-EMB-001" /><small v-if="form.errors.design_code" class="form-error">{{ form.errors.design_code }}</small></label>
                </div>
                <div class="form-grid">
                    <label>Design type / category<select v-model="form.category_id"><option value="">Choose a category</option><option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option></select><small v-if="form.errors.category_id" class="form-error">{{ form.errors.category_id }}</small></label>
                    <label>Area / hoop size<select v-model="form.area"><option value="">Choose area</option><option v-for="item in areas" :key="item" :value="item">{{ item }}</option></select><small v-if="form.errors.area" class="form-error">{{ form.errors.area }}</small></label>
                </div>
                <div class="form-grid">
                    <label>Needle / colour count<select v-model="form.needle_count"><option value="">Select count</option><option v-for="count in 12" :key="count" :value="count">{{ count }} {{ count === 1 ? 'needle / colour' : 'needles / colours' }}</option></select><small v-if="form.errors.needle_count" class="form-error">{{ form.errors.needle_count }}</small></label>
                    <label>Price (INR)<input v-model="form.price" type="number" min="0" step="0.01" placeholder="499" /><small v-if="form.errors.price" class="form-error">{{ form.errors.price }}</small></label>
                </div>

                <label>Design formats</label>
                <div class="format-checkbox-grid">
                    <label v-for="format in formats" :key="format" class="format-checkbox"><input v-model="form.supported_formats" type="checkbox" :value="format" /><span>{{ format }}</span></label>
                </div>
                <small v-if="form.errors.supported_formats" class="form-error">Select at least one design format.</small>

                <label class="editor-label">Design details<textarea v-model="form.details" class="details-editor" rows="8" placeholder="Describe stitch details, colour information, size guidance, machine compatibility and what is included..."></textarea><small v-if="form.errors.details" class="form-error">{{ form.errors.details }}</small></label>

                <div class="form-section-heading"><span>02</span><div><h3>Visuals</h3><p>Add a cover image and more preview images.</p></div></div>
                <label class="upload-drop"><ImagePlus :size="26" /><b>{{ editing ? 'Replace cover image (optional)' : 'Upload cover image' }}</b><small>JPG, PNG or WEBP · up to 5MB</small><input type="file" accept="image/jpeg,image/png,image/webp" @change="setCoverImage" /></label>
                <div v-if="form.cover_image" class="upload-selection">
                    <div class="upload-file-row"><ImagePlus :size="16" /><div><b>{{ form.cover_image.name }}</b><small>{{ fileSize(form.cover_image) }}</small></div><span v-if="form.processing" class="upload-processing">Processing {{ form.progress?.percentage || 0 }}%</span><span v-else class="upload-ready">Ready to upload</span></div>
                    <div v-if="form.processing" class="upload-progress"><span :style="{ width: `${form.progress?.percentage || 0}%` }"></span></div>
                </div>
                <small v-if="form.errors.cover_image" class="form-error">{{ form.errors.cover_image }}</small>
                <label class="upload-drop"><ImagePlus :size="26" /><b>Add multiple preview images</b><small>Choose multiple JPG, PNG or WEBP images · up to 12 images</small><input type="file" multiple accept="image/jpeg,image/png,image/webp" @change="setGalleryImages" /></label>
                <div v-if="form.gallery_images?.length" class="upload-selection">
                    <div class="upload-selection-header"><b>{{ form.gallery_images.length }} preview image(s) selected</b><span v-if="form.processing" class="upload-processing">Processing {{ form.progress?.percentage || 0 }}%</span><span v-else class="upload-ready">Ready to upload</span></div>
                    <div class="upload-file-list"><div v-for="file in form.gallery_images" :key="`${file.name}-${file.lastModified}`" class="upload-file-row"><ImagePlus :size="14" /><div><b>{{ file.name }}</b><small>{{ fileSize(file) }}</small></div></div></div>
                    <div v-if="form.processing" class="upload-progress"><span :style="{ width: `${form.progress?.percentage || 0}%` }"></span></div>
                </div>
                <small v-if="form.errors.gallery_images" class="form-error">{{ form.errors.gallery_images }}</small>
                <div v-if="editing && design.gallery_images?.length" class="current-files"><b><ImagePlus :size="15" /> Existing preview images</b><span>{{ design.gallery_images.length }} image(s) already uploaded</span></div>

                <div class="form-section-heading"><span>03</span><div><h3>Download package</h3><p>Upload one ZIP package for all embroidery formats.</p></div></div>
                <label class="upload-drop archive-drop"><FileArchive :size="26" /><b>Upload ZIP package</b><small>ZIP · up to 100MB · contains your embroidery files</small><input type="file" accept=".zip,application/zip" @change="setArchiveFile" /></label>
                <div v-if="form.archive_file" class="upload-selection archive-selection">
                    <div class="upload-file-row"><FileArchive :size="16" /><div><b>{{ form.archive_file.name }}</b><small>{{ fileSize(form.archive_file) }}</small></div><span v-if="form.processing" class="upload-processing">Processing {{ form.progress?.percentage || 0 }}%</span><span v-else class="upload-ready">Ready to upload</span></div>
                    <div v-if="form.processing" class="upload-progress"><span :style="{ width: `${form.progress?.percentage || 0}%` }"></span></div>
                </div>
                <small v-if="form.errors.archive_file" class="form-error">{{ form.errors.archive_file }}</small>
                <div v-if="editing && design.active_file_history?.length" class="current-files"><b><FilePenLine :size="15" /> Current active files</b><span v-for="file in design.active_file_history" :key="file.id">{{ file.format }} · {{ file.original_name }} · {{ file.review_status || 'approved' }}</span></div>
                

                <button class="button" :disabled="form.processing">{{ editing ? 'Save & resubmit for review' : 'Submit for review' }} <ArrowLeft :size="16" style="transform:rotate(180deg)" /></button>
                <div v-if="Object.keys(form.errors).length" class="form-error form-summary">Please review the highlighted fields and try again.</div>
            </form>
        </main>
    </div>
</template>
