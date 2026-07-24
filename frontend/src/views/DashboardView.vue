<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { PublicationService, type Publication } from '@/services/publications'

const router = useRouter()
const publications = ref<Publication[]>([])
const loading = ref(true)

onMounted(async () => {
  try {
    publications.value = await PublicationService.getAll()
  } catch (error) {
    console.error('Erro ao carregar dados do dashboard:', error)
  } finally {
    loading.value = false
  }
})
</script>

<template>
  <v-layout>
    <v-app-bar color="primary" density="compact">
      <v-app-bar-title>Dashboard</v-app-bar-title>
      <v-spacer></v-spacer>
      <v-btn variant="text" @click="router.push('/publications')">Ver Publicações</v-btn>
    </v-app-bar>
    <v-main class="bg-grey-lighten-4">
      <v-container>
        <v-row v-if="loading" justify="center" class="mt-10">
          <v-progress-circular indeterminate color="primary"></v-progress-circular>
        </v-row>
      </v-container>
    </v-main>
  </v-layout>
</template>
