<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { resetPassword } from '@/services/auth'
import type { ApiError } from '@/services/api'

const route = useRoute()
// const router = useRouter()

const password = ref('')
const passwordConfirmation = ref('')
const loading = ref(false)
const message = ref('')
const errorMessage = ref('')
const fieldErrors = ref<Record<string, string[]>>({})
const success = ref(false)

const email = ref('')
const token = ref('')

onMounted(() => {
  email.value = route.query.email?.toString() || ''
  token.value = route.query.token?.toString() || ''

  if (!email.value || !token.value) {
    errorMessage.value = 'Link de recuperação inválido ou expirado.'
  }
})

const handleSubmit = async () => {
  if (password.value !== passwordConfirmation.value) {
    errorMessage.value = 'As senhas não coincidem.'
    return
  }

  loading.value = true
  message.value = ''
  errorMessage.value = ''

  try {
    const res = await resetPassword({
      email: email.value,
      token: token.value,
      password: password.value,
      password_confirmation: passwordConfirmation.value,
    })

    success.value = true
    message.value = res.message || 'Senha redefinida com sucesso!'
  } catch (e) {
    const error = e as ApiError

    errorMessage.value =
      Object.values(error.errors || {})?.[0]?.[0] ||
      error.message ||
      'Ocorreu um erro ao redefinir a senha.'

    if (error.isValidationError) {
      fieldErrors.value = error.errors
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
        <v-card class="elevation-4 pa-4" rounded="lg">
          <v-card-title class="text-h5 font-weight-bold text-center">
            Criar Nova Senha
          </v-card-title>

          <v-card-text>
            <p class="text-body-2 text-medium-emphasis mb-4 text-center">
              Digite sua nova senha abaixo para redefinir seu acesso.
            </p>

            <v-alert v-if="message" type="success" variant="tonal" class="mb-4">
              {{ message }}
            </v-alert>

            <v-alert v-if="errorMessage" type="error" variant="tonal" class="mb-4" closable>
              {{ errorMessage }}
            </v-alert>

            <v-form @submit.prevent="handleSubmit" v-if="!success">
              <v-text-field
                v-model="password"
                label="Nova Senha"
                type="password"
                prepend-inner-icon="mdi-lock-outline"
                variant="outlined"
                density="compact"
                :rules="[
                  (v) => !!v || 'Senha é obrigatória',
                  (v) => v.length >= 8 || 'Mínimo de 8 caracteres',
                ]"
                required
              ></v-text-field>

              <v-text-field
                v-model="passwordConfirmation"
                label="Confirme a Nova Senha"
                type="password"
                prepend-inner-icon="mdi-lock-check-outline"
                variant="outlined"
                density="compact"
                :rules="[
                  (v) => !!v || 'Confirmação é obrigatória',
                  (v) => v === password || 'As senhas não coincidem',
                ]"
                required
              ></v-text-field>

              <v-btn type="submit" color="primary" block class="mt-4" :loading="loading">
                Redefinir Senha
              </v-btn>
            </v-form>

            <v-btn v-if="success" color="primary" block class="mt-4" to="/login">
              Ir para o Login
            </v-btn>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
  </v-container>
</template>
