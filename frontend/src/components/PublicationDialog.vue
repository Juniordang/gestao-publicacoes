<script setup lang="ts">
import { ref, watch } from 'vue'
import { PublicationService, type Publication } from '@/services/publications'

const props = defineProps<{
  modelValue: boolean
  editingItem: Publication | null
}>()

const statusItems = [
  { title: 'Rascunho', value: 'draft' },
  { title: 'Agendado', value: 'scheduled' },
  { title: 'Cancelado', value: 'canceled' },
  { title: 'Publicado', value: 'published' },
]

const network = [
  { title: 'TikTok', value: 'tiktok' },
  { title: 'Instagram', value: 'instagram' },
  { title: 'Facebook', value: 'facebook' },
  { title: 'Linkedin', value: 'linkedin' },
]

const emit = defineEmits(['update:modelValue', 'saved'])

const form = ref({
  title: '',
  content: '',
  status: 'draft',
  social_network: '',
  scheduled_at: '',
})

const loading = ref(false)

// Observa se o dialog abriu para preencher o formulário (se for edição)
watch(
  () => props.editingItem,
  (val) => {
    if (val) {
      form.value = { ...val, scheduled_at: val.scheduled_at || '' }
    } else {
      form.value = { title: '', content: '', status: 'draft', social_network: '', scheduled_at: '' }
    }
  },
)

const close = () => emit('update:modelValue', false)

const save = async () => {
  loading.value = true
  try {
    if (props.editingItem) {
      await PublicationService.update(props.editingItem.id, form.value)
    } else {
      await PublicationService.create(form.value)
    }
    emit('saved')
    close()
  } catch (e) {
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
  >
    <v-card>
      <v-card-title>{{ editingItem ? 'Editar Publicação' : 'Nova Publicação' }}</v-card-title>
      <v-card-text>
        <v-text-field v-model="form.title" label="Título" variant="outlined"></v-text-field>
        <v-textarea v-model="form.content" label="Conteúdo" variant="outlined"></v-textarea>
        <v-select
          v-model="form.status"
          :items="statusItems"
          label="Status"
          variant="outlined"
        ></v-select>
        <v-select
          v-model="form.social_network"
          :items="network"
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
        <v-btn variant="text" @click="close">Cancelar</v-btn>
        <v-btn color="primary" :loading="loading" @click="save">Salvar</v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>
