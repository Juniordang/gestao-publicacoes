<script setup lang="ts">
import { ref, onMounted, watch } from 'vue'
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
import { NETWORK_OPTIONS, STATUS_OPTIONS } from '@/constants/publications'
import type { ApiError } from '@/services/api'

const router = useRouter()
const publications = ref<Publication[]>([])
const loading = ref(true)

const page = ref(1)
const filterStatus = ref('')
const filterNetwork = ref('')
const totalItems = ref(0)
const lastPage = ref(1)
const itemsPerPage = ref(10)
const startDate = ref('')
const endDate = ref('')

const errorMessage = ref('')
const fieldErrors = ref<Record<string, string[]>>({})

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
  } catch (e) {
    const error = e as ApiError

    const consoleErrorMessage =
      Object.values(error.errors || {})?.[0]?.[0] ||
      error.message ||
      'Erro inesperado ao atualizar a lista.'

    console.error('Erro ao atualizar lista:', consoleErrorMessage)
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

const fetchPublications = async (pageParam = page.value) => {
  loading.value = true
  errorMessage.value = ''

  try {
    const queryParams = {
      page: pageParam,
      search: search.value || null,
      status: filterStatus.value || null,
      social_network: filterNetwork.value || null,
      start_date: startDate.value || null,
      end_date: endDate.value || null,
    }

    console.log('dados: ', queryParams)

    const result = await PublicationService.getAll(queryParams)
    publications.value = result.data
    lastPage.value = result.last_page
    totalItems.value = result.total

    console.log(totalItems.value)
  } catch (e) {
    const error = e as ApiError

    errorMessage.value =
      Object.values(error.errors || {})?.[0]?.[0] ||
      error.message ||
      'Ocorreu um erro ao carregar as publicações.'

    if (error.isValidationError) {
      fieldErrors.value = error.errors
    }
  } finally {
    loading.value = false
  }
}

watch(page, (newPage) => {
  fetchPublications(newPage)
})

onMounted(fetchPublications)

const handleLogout = async () => {
  try {
    const token = localStorage.getItem('token')
    await AuthService.logout(token)
  } catch (e) {
    const error = e as ApiError

    const consoleErrorMessage =
      Object.values(error.errors || {})?.[0]?.[0] ||
      error.message ||
      'Erro inesperado ao deslogar do servidor.'

    console.error('Falha na API durante o logout:', consoleErrorMessage)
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
    } catch (e) {
      const error = e as ApiError

      const alertMessage =
        Object.values(error.errors || {})?.[0]?.[0] ||
        error.message ||
        'Erro inesperado ao excluir a publicação.'

      console.error('Erro ao excluir:', alertMessage)

      alert(alertMessage)
    }
  }
}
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
            clearable
            @update:model-value="() => fetchPublications(1)"
            class="mb-4"
          ></v-text-field>

          <v-row class="mb-4">
            <v-col cols="12" md="3">
              <v-select
                v-model="filterStatus"
                label="Status"
                :items="STATUS_OPTIONS"
                clearable
                @update:model-value="() => fetchPublications(1)"
              ></v-select>
            </v-col>
            <v-col cols="12" md="3">
              <v-select
                v-model="filterNetwork"
                label="Rede Social"
                :items="NETWORK_OPTIONS"
                clearable
                @update:model-value="() => fetchPublications(1)"
              ></v-select>
            </v-col>
            <v-col cols="12" md="3">
              <v-text-field
                v-model="startDate"
                label="Data Inicial"
                type="date"
                variant="outlined"
                density="compact"
                clearable
                @update:model-value="() => fetchPublications(1)"
              ></v-text-field>
            </v-col>

            <v-col cols="12" md="3">
              <v-text-field
                v-model="endDate"
                label="Data Final"
                type="date"
                variant="outlined"
                density="compact"
                clearable
                @update:model-value="() => fetchPublications(1)"
              ></v-text-field>
            </v-col>
          </v-row>

          <v-data-table-server
            :items="publications"
            :headers="headers"
            :items-length="totalItems"
            v-model:page="page"
            v-model:items-per-page="itemsPerPage"
            :loading="loading"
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
          </v-data-table-server>
        </v-card>
      </v-container>
    </v-main>
  </v-layout>
</template>
