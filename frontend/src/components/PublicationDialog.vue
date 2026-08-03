<script setup lang="ts">
import { ref, watch } from 'vue'
import { PublicationService, type Publication } from '@/services/publications'
import { NETWORK_OPTIONS, STATUS_OPTIONS } from '@/constants/publications'
import type { ApiError } from '@/services/api'

const props = defineProps<{
  modelValue: boolean
  editingItem: Publication | null
}>()

const emit = defineEmits(['update:modelValue', 'saved'])

const errorMessage = ref('')
const successMessage = ref('')

const form = ref({
  title: '',
  content: '',
  status: 'draft',
  social_network: '',
  scheduled_at: '',
})

const loading = ref(false)

watch([() => props.modelValue, () => props.editingItem], ([isOpen, item]) => {
  if (isOpen) {
    errorMessage.value = ''
    successMessage.value = ''

    if (item) {
      const formattedDate = item.scheduled_at ? item.scheduled_at.slice(0, 16) : ''
      form.value = { ...item, scheduled_at: formattedDate }
    } else {
      form.value = {
        title: '',
        content: '',
        status: 'draft',
        social_network: '',
        scheduled_at: '',
      }
    }
  }
})

const close = () => {
  errorMessage.value = ''
  successMessage.value = ''
  emit('update:modelValue', false)
}

const save = async () => {
  loading.value = true
  errorMessage.value = ''
  successMessage.value = ''

  try {
    const payload = { ...form.value }

    if (payload.status !== 'scheduled') {
      payload.scheduled_at = ''
    }

    if (props.editingItem) {
      await PublicationService.update(props.editingItem.id, payload)
    } else {
      await PublicationService.create(payload)
    }

    successMessage.value = 'Salvo com sucesso!'

    emit('saved')

    setTimeout(() => {
      close()
    }, 1500)
  } catch (e) {
    const error = e as ApiError
    errorMessage.value =
      Object.values(error.errors || {})?.[0]?.[0] || error.message || 'Ocorreu um erro ao salvar.'
    console.error('Erro ao salvar:', e)
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <v-dialog
    :model-value="modelValue"
    @update:model-value="emit('update:modelValue', $event)"
    max-width="500"
    persistent
  >
    <v-card>
      <v-card-title>{{ editingItem ? 'Editar Publicação' : 'Nova Publicação' }}</v-card-title>

      <v-card-text>
        <v-alert v-if="successMessage" type="success" variant="tonal" class="mb-4">
          {{ successMessage }}
        </v-alert>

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

        <v-text-field v-model="form.title" label="Título" variant="outlined"></v-text-field>
        <v-textarea v-model="form.content" label="Conteúdo" variant="outlined"></v-textarea>
        <v-select
          v-model="form.status"
          :items="STATUS_OPTIONS"
          label="Status"
          variant="outlined"
        ></v-select>
        <v-select
          v-model="form.social_network"
          :items="NETWORK_OPTIONS"
          label="Rede Social"
          variant="outlined"
        ></v-select>

        <v-text-field
          v-if="form.status === 'scheduled'"
          v-model="form.scheduled_at"
          type="datetime-local"
          label="Data e Hora do Agendamento"
          variant="outlined"
          class="mt-2"
        ></v-text-field>
      </v-card-text>

      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn variant="text" @click="close" :disabled="loading || !!successMessage"
          >Cancelar</v-btn
        >
        <v-btn color="primary" :loading="loading" :disabled="!!successMessage" @click="save"
          >Salvar</v-btn
        >
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>
