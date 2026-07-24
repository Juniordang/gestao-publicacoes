<script setup lang="ts">
import { useRouter } from 'vue-router'

const router = useRouter()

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
        <v-btn icon="mdi-logout" variant="text" @click="handleLogout" title="Sair"></v-btn>
      </template>
    </v-app-bar>

    <v-main>
      <v-container>
        <v-row>
          <v-col cols="12">
            <v-card class="mt-4" elevation="2">
              <v-card-title class="text-h5">Bem-vindo!</v-card-title>
              <v-card-text>
                Você acessou a área restrita do sistema. A lista de publicações entrará aqui.
              </v-card-text>
            </v-card>
          </v-col>
        </v-row>
      </v-container>
    </v-main>
  </v-layout>
</template>
