<script setup lang="ts">
import { ref, onMounted, computed, watch } from 'vue'
import { useRouter } from 'vue-router'
import { PublicationService, type Publication } from '@/services/publications'
import PublicationDialog from '@/components/PublicationDialog.vue'
import {
  formatSocialNetwork,
  getDynamicDate,
  translateStatus,
  getStatusColor,
} from '@/utils/formatters'
import { AuthService } from '@/services/auth'

const router = useRouter()
const publications = ref<Publication[]>([])
const loading = ref(true)

const page = ref(1)
const lastPage = ref(1)

const dialogVisible = ref(false)
const editingItem = ref<Publication | null>(null)
const search = ref('')

const openCreate = () => {
  editingItem.value = null
  dialogVisible.value = true
}

const openEdit = (item: Publication) => {
  editingItem.value = item
  dialogVisible.value = true
}

const refreshData = async () => {
  try {
    publications.value = (await PublicationService.getAll()).data
  } catch (error) {
    console.error('Erro ao atualizar lista:', error)
  }
}

const headers = [
  { title: 'Usuário', key: 'user.name' },
  { title: 'Título', key: 'title' },
  { title: 'Rede Social', key: 'social_network' },
  { title: 'Status', key: 'status' },
  { title: 'Data', key: 'dynamic_date' },
  { title: 'Ações', key: 'actions', sortable: false },
]

const fetchPublications = async () => {
  loading.value = true
  try {
    const result = await PublicationService.getAll(page.value)
    publications.value = result.data
    lastPage.value = result.last_page
  } catch (error) {
    console.error('Erro ao buscar publicações:', error)
  } finally {
    loading.value = false
  }
}

watch(page, fetchPublications)

onMounted(fetchPublications)

const handleLogout = async () => {
  try {
    await AuthService.logout()
  } catch (error) {
    console.error('Erro ao deslogar do servidor:', error)
  } finally {
    localStorage.removeItem('token')
    router.push('/login')
  }
}

const deleteItem = async (id: number) => {
  if (confirm('Tem certeza que deseja excluir esta publicação?')) {
    try {
      await PublicationService.delete(id)
      await refreshData()
    } catch (error) {
      console.error('Erro ao excluir:', error)
      alert('Erro ao excluir a publicação.')
    }
  }
}

const filteredPublications = computed(() => {
  return publications.value.filter(
    (p) =>
      p.title.toLowerCase().includes(search.value.toLowerCase()) ||
      p.content.toLowerCase().includes(search.value.toLowerCase()),
  )
})
</script>

<template>
  <PublicationDialog v-model="dialogVisible" :editing-item="editingItem" @saved="refreshData" />

  <v-layout>
    <v-app-bar color="primary" density="compact">
      <v-app-bar-title>Gestão de Publicações</v-app-bar-title>
      <template v-slot:append>
        <v-btn variant="text" @click="router.push('/dashboard')">Dashboard</v-btn>

        <v-btn icon="mdi-logout" variant="text" @click="handleLogout"></v-btn>
      </template>
    </v-app-bar>

    <v-main>
      <v-container>
        <v-card elevation="2" class="pa-4">
          <v-card-title class="d-flex justify-space-between align-center">
            Lista de Publicações
            <v-btn color="primary" prepend-icon="mdi-plus" @click="openCreate">Nova</v-btn>
          </v-card-title>

          <v-text-field
            v-model="search"
            label="Pesquisar publicações..."
            prepend-inner-icon="mdi-magnify"
            variant="outlined"
            density="compact"
            class="mb-4"
          ></v-text-field>

          <v-data-table
            :items="filteredPublications"
            :loading="loading"
            :headers="headers"
            :items-per-page-options="[]"
            class="mt-4"
          >
            <template #item.social_network="{ item }">
              {{ formatSocialNetwork(item.social_network) }}
            </template>

            <template #item.status="{ item }">
              <v-chip size="small" :color="getStatusColor(item.status)" variant="tonal">
                {{ translateStatus(item.status) }}
              </v-chip>
            </template>

            <template #item.dynamic_date="{ item }">
              {{ getDynamicDate(item) }}
            </template>

            <template #item.actions="{ item }">
              <v-btn
                icon="mdi-pencil"
                size="small"
                variant="text"
                color="blue"
                @click="openEdit(item)"
              ></v-btn>
              <v-btn
                icon="mdi-delete"
                size="small"
                variant="text"
                color="red"
                @click="deleteItem(item.id)"
              ></v-btn>
            </template>
          </v-data-table>
        </v-card>
      </v-container>
    </v-main>
  </v-layout>
</template>
