<script setup lang="ts">
import { ref } from 'vue'
import { sendForgotPassword } from '@/services/auth'
import type { ApiError } from '@/services/api'

const email = ref('')
const loading = ref(false)
const message = ref('')
const errorMessage = ref('')

const handleSubmit = async () => {
  if (!email.value) return

  loading.value = true
  message.value = ''
  errorMessage.value = ''

  try {
    const res = await sendForgotPassword(email.value)
    message.value = res.message || 'Link de recuperação enviado com sucesso!'
    email.value = ''
  } catch (e) {
    const error = e as ApiError

    errorMessage.value =
      Object.values(error.errors || {})?.[0]?.[0] ||
      error.message ||
      'Ocorreu um erro ao enviar o link de recuperação.'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <v-container class="fill-height" fluid>
    <v-row align="center" justify="center">
      <v-col cols="12" sm="8" md="4">
        <v-card class="elevation-4 pa-4" rounded="lg">
          <v-card-title class="text-h5 font-weight-bold text-center">
            Recuperar Senha
          </v-card-title>

          <v-card-text>
            <p class="text-body-2 text-medium-emphasis mb-4 text-center">
              Informe seu e-mail cadastrado para receber as instruções de redefinição.
            </p>

            <v-alert v-if="message" type="success" variant="tonal" class="mb-4" closable>
              {{ message }}
            </v-alert>

            <v-alert v-if="errorMessage" type="error" variant="tonal" class="mb-4" closable>
              {{ errorMessage }}
            </v-alert>

            <v-form @submit.prevent="handleSubmit">
              <v-text-field
                v-model="email"
                label="E-mail"
                type="email"
                prepend-inner-icon="mdi-email-outline"
                variant="outlined"
                density="compact"
                :rules="[(v) => !!v || 'E-mail é obrigatório']"
                required
              ></v-text-field>

              <v-btn type="submit" color="primary" block class="mt-2" :loading="loading">
                Enviar link
              </v-btn>
            </v-form>
          </v-card-text>

          <v-card-actions class="justify-center">
            <v-btn variant="text" size="small" to="/login"> Voltar para o Login </v-btn>
          </v-card-actions>
        </v-card>
      </v-col>
    </v-row>
  </v-container>
</template>
