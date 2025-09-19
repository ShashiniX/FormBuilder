<template>
  <form @submit.prevent="submitForm">
    <div v-for="f in form.fields" :key="f.id" class="field">
      <label>{{ f.label }} <span v-if="f.required">*</span></label>

      <input v-if="f.type === 'text'" v-model="answers[f.id]" type="text" />
      <textarea v-if="f.type === 'textarea'" v-model="answers[f.id]"></textarea>

      <div v-if="f.type === 'radio'">
        <div v-for="opt in f.options" :key="opt.id">
          <input type="radio" :name="'field_'+f.id" :value="opt.value" v-model="answers[f.id]" />
          <label>{{ opt.label }}</label>
        </div>
      </div>

      <div v-if="f.type === 'checkbox'">
        <div v-for="opt in f.options" :key="opt.id">
          <input type="checkbox" :value="opt.value" :id="'f'+f.id+'opt'+opt.id"
                 @change="toggleCheckbox(f.id, opt.value, $event.target.checked)"
                 :checked="Array.isArray(answers[f.id]) && answers[f.id].includes(opt.value)" />
          <label>{{ opt.label }}</label>
        </div>
      </div>

      <div class="error" v-if="errors[f.id]">{{ errors[f.id] }}</div>
    </div>

    <button type="submit">Submit</button>
    <div v-if="success">Thanks! Your submission was received.</div>
  </form>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import axios from 'axios';
const formId = /* get from route */ 1;
const form = ref(null);
const answers = reactive({});
const errors = reactive({});
const success = ref(false);

onMounted(async () => {
  const { data } = await axios.get(`/api/forms/${formId}`);
  form.value = data;
  // init answers
  form.value.fields.forEach(f => {
    answers[f.id] = f.type === 'checkbox' ? [] : null;
  });
});

function toggleCheckbox(fieldId, value, checked) {
  if (!Array.isArray(answers[fieldId])) answers[fieldId] = [];
  if (checked) answers[fieldId].push(value);
  else answers[fieldId] = answers[fieldId].filter(v => v !== value);
}

async function submitForm() {
  errors.value = {};
  try {
    const payload = { answers: {} };
    Object.keys(answers).forEach(k => {
      payload.answers[k] = answers[k];
    });
    await axios.post(`/api/forms/${formId}/submit`, payload);
    success.value = true;
  } catch (err) {
    if (err.response?.data?.errors) {
      // convert Laravel style errors into fields
      Object.entries(err.response.data.errors).forEach(([key, arr]) => {
        // keys are like answers.123 or answers.123.0
        const match = key.match(/^answers\.(\d+)/);
        if (match) errors[match[1]] = arr.join(' ');
      });
    }
  }
}
</script>
