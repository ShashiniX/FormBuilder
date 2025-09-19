<template>
  <div>
    <input v-model="title" placeholder="Form Title" />
    <div class="add-field-buttons">
      <button @click="addField('text')">+ Text Input</button>
      <button @click="addField('textarea')">+ Text Area</button>
      <button @click="addField('checkbox')">+ Checkbox</button>
      <button @click="addField('radio')">+ Radio</button>
    </div>

    <div v-for="(field, idx) in fields" :key="field._tmpid">
      <FieldCard :field="field" @remove="removeField(idx)"
                 @moveUp="moveUp(idx)" @moveDown="moveDown(idx)"
                 @update="val => fields[idx] = val" />
    </div>

    <button @click="save">Save Form</button>
    <button @click="$router.push('/forms')">Cancel</button>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import axios from 'axios';
import FieldCard from '@/components/FieldCard.vue';
const props = defineProps({ formId: { type: Number, default: null } });
const title = ref('');
const fields = ref([]);

onMounted(async () => {
  if (props.formId) {
    const { data } = await axios.get(`/api/forms/${props.formId}`);
    title.value = data.title;
    fields.value = data.fields.map(f => ({
      id: f.id,
      type: f.type,
      label: f.label,
      required: f.required,
      options: f.options ? f.options.map(o => ({ label: o.label, value: o.value })) : [],
      _tmpid: `f-${f.id}`
    }));
  }
});

function addField(type) {
  fields.value.push({ _tmpid: `tmp-${Date.now()}-${Math.random()}`, type, label: '', required: false, options: [] });
}
function removeField(i) { fields.value.splice(i,1); }
function moveUp(i) { if (i>0) fields.value.splice(i-1,0,fields.value.splice(i,1)[0]); }
function moveDown(i) { if (i<fields.value.length-1) fields.value.splice(i+1,0,fields.value.splice(i,1)[0]); }

async function save() {
  const payload = {
    title: title.value,
    fields: fields.value.map((f, i) => ({
      type: f.type, label: f.label, required: !!f.required, position: i, options: f.options || []
    }))
  };
  if (props.formId) {
    await axios.put(`/api/forms/${props.formId}`, payload);
  } else {
    await axios.post('/api/forms', payload);
  }
  // redirect to forms list / show
  window.location.href = '/#/forms';
}
</script>
