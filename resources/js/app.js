import './bootstrap';
import { createApp } from 'vue';
import App from './App.vue';
import router from './router';

// Import global components
import FormsList from './pages/FormsList.vue';
import FormBuilder from './pages/FormBuilder.vue';
import FormPreview from './pages/FormPreview.vue';
import SubmissionsList from './pages/SubmissionsList.vue';
import SubmissionDetail from './pages/SubmissionDetail.vue';

const app = createApp(App);

// Register global components
app.component('forms-list', FormsList);
app.component('form-builder', FormBuilder);
app.component('form-preview', FormPreview);
app.component('submissions-list', SubmissionsList);
app.component('submission-detail', SubmissionDetail);

// Use router if available
app.use(router);

// Mount the app
app.mount('#app');