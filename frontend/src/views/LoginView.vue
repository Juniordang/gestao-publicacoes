<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { AuthService } from '@/services/auth'
import type { ApiError } from '@/services/api'

const router = useRouter()

const email = ref('')
const password = ref('')
const loading = ref(false)
const errorMessage = ref('')
const isFormValid = ref(false)

const rules = {
  required: (value: string) => !!value || 'Campo obrigatório.',
  email: (value: string) => {
    const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
    return pattern.test(value) || 'E-mail inválido.'
  },
}

const handleLogin = async () => {
  if (!isFormValid.value) return

  loading.value = true
  errorMessage.value = ''

  try {
    const data = await AuthService.login({
      email: email.value,
      password: password.value,
    })

    localStorage.setItem('token', data.access_token)
    router.push('/publications')
  } catch (e) {
    const error = e as ApiError

    if (error.isValidationError && Object.keys(error.errors).length > 0) {
      errorMessage.value =
        Object.values(error.errors)?.[0]?.[0] || error.message || 'Ocorreu um erro inesperado.'
    } else {
      errorMessage.value = error.message || 'Ocorreu um erro inesperado.'
    }
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <v-container class="fill-height" fluid>
    <v-row align="center" justify="center">
      <v-col cols="12" sm="8" md="4">
        <v-card class="elevation-12" rounded="lg">
          <v-toolbar color="primary" dark flat>
            <v-toolbar-title class="text-h6 font-weight-bold"> Acesso ao Sistema </v-toolbar-title>
          </v-toolbar>

          <v-card-text class="pa-6">
            <v-alert
              v-if="errorMessage"
              type="error"
              variant="tonal"
              class="mb-4"
              closable
              @click:close="errorMessage = ''"
            >
              {{ errorMessage }}
            </v-alert>

            <v-form v-model="isFormValid" @submit.prevent="handleLogin" autocomplete="off">
              <v-text-field
                v-model="email"
                label="E-mail"
                name="email"
                prepend-inner-icon="mdi-email-outline"
                type="email"
                :rules="[rules.required, rules.email]"
                variant="outlined"
                autocomplete="off"
                class="mb-2"
              ></v-text-field>

              <v-text-field
                v-model="password"
                label="Senha"
                name="password"
                prepend-inner-icon="mdi-lock-outline"
                type="password"
                autocomplete="new-password"
                :rules="[rules.required]"
                variant="outlined"
                class="mb-2"
              ></v-text-field>

              <div class="d-flex justify-end mb-2">
                <v-btn
                  variant="text"
                  size="small"
                  color="primary"
                  to="/forgot-password"
                  class="text-caption text-none pa-0"
                >
                  Esqueceu sua senha?
                </v-btn>
              </div>

              <v-btn
                type="submit"
                color="primary"
                block
                size="large"
                class="mt-4"
                :loading="loading"
                :disabled="!isFormValid"
              >
                Entrar
              </v-btn>
            </v-form>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
  </v-container>
</template>
