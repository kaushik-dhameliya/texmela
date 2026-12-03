<script setup>
import { computed, ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { CheckCircle2, X, AlertCircle } from 'lucide-vue-next';
const page=usePage(); const visible=ref(false); const message=ref(''); const kind=ref('success');
const flash=computed(()=>page.props?.flash||{});
watch(flash,(value)=>{ const next=value.success||value.error; if(next){message.value=next; kind.value=value.error?'error':'success'; visible.value=true; window.setTimeout(()=>visible.value=false,5000); } },{deep:true,immediate:true});
</script>
<template><div v-if="visible" class="flash-toast" :class="kind"><CheckCircle2 v-if="kind==='success'" :size="17"/><AlertCircle v-else :size="17"/><span>{{ message }}</span><button @click="visible=false"><X :size="15"/></button></div></template>
