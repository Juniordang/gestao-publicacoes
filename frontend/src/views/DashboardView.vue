<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { useRouter } from 'vue-router'
import { PublicationService, type Publication } from '@/services/publications'
import { getDynamicDate, translateStatus, getStatusColor } from '@/utils/formatters'
import { AuthService } from '@/services/auth'
import type { ApiError } from '@/services/api'

const router = useRouter()
const publications = ref<Publication[]>([])
const loading = ref(true)

onMounted(async () => {
  try {
    publications.value = (await PublicationService.getAll()).data
  } catch (e) {
    const error = e as ApiError

    const consoleErrorMessage =
      Object.values(error.errors || {})?.[0]?.[0] ||
      error.message ||
      'Erro inesperado ao carregar dados do dashboard.'

    console.error('Erro ao carregar dados do dashboard:', consoleErrorMessage)
  } finally {
    loading.value = false
  }
})

const totalPublications = computed(() => publications.value.length)
const totalDrafts = computed(() => publications.value.filter((p) => p.status === 'draft').length)
const totalScheduled = computed(
  () => publications.value.filter((p) => p.status === 'scheduled').length,
)
const totalPublished = computed(
  () => publications.value.filter((p) => p.status === 'published').length,
)

const upcomingScheduled = computed(() => {
  return publications.value
    .filter((p) => p.status === 'scheduled' && p.scheduled_at)
    .sort((a, b) => new Date(a.scheduled_at!).getTime() - new Date(b.scheduled_at!).getTime())
    .slice(0, 5)
})

const handleLogout = async () => {
  try {
    const token = localStorage.getItem('token')

    await AuthService.logout(token)
  } catch (e) {
    const error = e as ApiError

    const consoleErrorMessage =
      Object.values(error.errors || {})?.[0]?.[0] ||
      error.message ||
      'Ocorreu um erro ao deslogar do servidor.'

    console.error('Erro ao deslogar do servidor:', consoleErrorMessage)
  } finally {
    localStorage.removeItem('token')
    router.push('/login')
  }
}
</script>

<template>
  <v-layout>
    <v-app-bar color="primary" density="compact">
      <v-app-bar-title>Dashboard</v-app-bar-title>
      <v-spacer></v-spacer>
      <v-btn variant="text" @click="router.push('/publications')">Ver Publicações</v-btn>
      <v-btn icon="mdi-logout" variant="text" @click="handleLogout"></v-btn>
    </v-app-bar>
    <v-main class="bg-grey-lighten-4">
      <v-container>
        <v-row v-if="loading" justify="center" class="mt-10">
          <v-progress-circular indeterminate color="primary"></v-progress-circular>
        </v-row>

        <div v-else>
          <v-row>
            <v-col cols="12" sm="6" md="3">
              <v-card elevation="2" class="pa-4 text-center">
                <div class="text-h4 font-weight-bold">{{ totalPublications }}</div>
                <div class="text-subtitle-1 text-grey-darken-1">Total</div>
              </v-card>
            </v-col>
            <v-col cols="12" sm="6" md="3">
              <v-card elevation="2" class="pa-4 text-center">
                <div class="text-h4 font-weight-bold text-green">{{ totalPublished }}</div>
                <div class="text-subtitle-1 text-grey-darken-1">Publicadas</div>
              </v-card>
            </v-col>
            <v-col cols="12" sm="6" md="3">
              <v-card elevation="2" class="pa-4 text-center">
                <div class="text-h4 font-weight-bold text-blue">{{ totalScheduled }}</div>
                <div class="text-subtitle-1 text-grey-darken-1">Agendadas</div>
              </v-card>
            </v-col>
            <v-col cols="12" sm="6" md="3">
              <v-card elevation="2" class="pa-4 text-center">
                <div class="text-h4 font-weight-bold text-grey">{{ totalDrafts }}</div>
                <div class="text-subtitle-1 text-grey-darken-1">Rascunhos</div>
              </v-card>
            </v-col>
          </v-row>

          <v-row class="mt-6">
            <v-col cols="12">
              <v-card elevation="2" class="pa-4">
                <v-card-title>Próximos Agendamentos</v-card-title>

                <v-table v-if="upcomingScheduled.length > 0">
                  <thead>
                    <tr>
                      <th class="text-left">Título</th>
                      <th class="text-left">Data Programada</th>
                      <th class="text-left">Status</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="item in upcomingScheduled" :key="item.id">
                      <td>{{ item.title }}</td>
                      <td>{{ getDynamicDate(item) }}</td>
                      <td>
                        <v-chip size="small" :color="getStatusColor(item.status)" variant="tonal">
                          {{ translateStatus(item.status) }}
                        </v-chip>
                      </td>
                    </tr>
                  </tbody>
                </v-table>

                <v-alert v-else type="info" variant="tonal" class="mt-4">
                  Nenhuma publicação agendada no momento.
                </v-alert>
              </v-card>
            </v-col>
          </v-row>
        </div>
      </v-container>
    </v-main>
  </v-layout>
</template>
