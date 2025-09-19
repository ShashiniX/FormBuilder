import { createRouter, createWebHistory } from 'vue-router'
import FormsList from './pages/FormsList.vue'
import FormBuilder from './pages/FormBuilder.vue'
import FormPreview from './pages/FormPreview.vue'
import SubmissionsList from './pages/SubmissionsList.vue'
import SubmissionDetail from './pages/SubmissionDetail.vue'

const routes = [
  { path: '/', component: FormsList },
  { path: '/forms/create', component: FormBuilder },
  { path: '/forms/:id/edit', component: FormBuilder, props: true },
  { path: '/forms/:id/preview', component: FormPreview, props: true },
  { path: '/forms/:id/submissions', component: SubmissionsList, props: true },
  { path: '/forms/:id/submissions/:submissionId', component: SubmissionDetail, props: true },
]

export default createRouter({
  history: createWebHistory(),
  routes,
})
