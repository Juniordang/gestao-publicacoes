<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { PublicationService, type Publication } from '@/services/publications'

const router = useRouter()
const publications = ref<Publication[]>([])
const loading = ref(true)

const headers = [
  { title: 'Usuário', key: 'user.name' },
  { title: 'Título', key: 'title' },
  { title: 'Conteúdo', key: 'content' },
  { title: 'Data Criação', key: 'created_at' },
  { title: 'Data de Publicação', key: 'published_at' },
  { title: 'Rede Social', key: 'social_network' },
  { title: 'Data de Agendamento', key: 'scheduled_at' },
  { title: 'Status', key: 'status' },
]

const translateStatus = (status: string) => {
  const statusMap: Record<string, string> = {
    draft: 'Rascunho',
    scheduled: 'Agendado',
    canceled: 'Cancelado',
    published: 'Publicado',
  }
  return statusMap[status] || status
}

const getStatusColor = (status: string) => {
  const colorMap: Record<string, string> = {
    draft: 'grey',
    scheduled: 'blue',
    canceled: 'red',
    published: 'green',
  }
  return colorMap[status] || 'grey'
}

const formatDate = (dateString: string) => {
  if (!dateString) return '-'

  return new Date(dateString).toLocaleDateString('pt-BR', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}

onMounted(async () => {
  try {
    publications.value = await PublicationService.getAll()
  } catch (error) {
    console.error('Erro ao carregar publicações:', error)
  } finally {
    loading.value = false
  }
})

const handleLogout = () => {
  localStorage.removeItem('token')
  router.push('/login')
}
</script>

<template>
  <v-layout>
    <v-app-bar color="primary" density="compact">
      <v-app-bar-title>Gestão de Publicações</v-app-bar-title>
      <template v-slot:append>
        <v-btn icon="mdi-logout" variant="text" @click="handleLogout"></v-btn>
      </template>
    </v-app-bar>

    <v-main>
      <v-container>
        <v-card elevation="2" class="pa-4">
          <v-card-title class="d-flex justify-space-between align-center">
            Lista de Publicações
            <v-btn color="primary" prepend-icon="mdi-plus">Nova</v-btn>
          </v-card-title>

          <v-data-table :items="publications" :loading="loading" :headers="headers" class="mt-4">
            <template #item.content="{ item }">
              <v-tooltip location="top">
                <template v-slot:activator="{ props }">
                  <div
                    v-bind="props"
                    style="
                      max-width: 200px;
                      white-space: nowrap;
                      overflow: hidden;
                      text-overflow: ellipsis;
                      cursor: help;
                    "
                  >
                    {{ item.content }}
                  </div>
                </template>

                <div style="max-width: 300px">
                  {{ item.content }}
                </div>
              </v-tooltip>
            </template>

            <template #item.status="{ item }">
              <v-chip size="small" :color="getStatusColor(item.status)" variant="tonal">
                {{ translateStatus(item.status) }}
              </v-chip>
            </template>
            <template #item.created_at="{ item }">
              {{ formatDate(item.created_at) }}
            </template>

            <template #item.published_at="{ item }">
              {{ formatDate(item.published_at) }}
            </template>

            <template #item.scheduled_at="{ item }">
              {{ formatDate(item.scheduled_at) }}
            </template>
          </v-data-table>
        </v-card>
      </v-container>
    </v-main>
  </v-layout>
</template>
