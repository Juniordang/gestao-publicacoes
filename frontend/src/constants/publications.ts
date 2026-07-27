export interface SelectOption {
  title: string
  value: string
}

export const STATUS_OPTIONS: SelectOption[] = [
  { title: 'Rascunho', value: 'draft' },
  { title: 'Agendado', value: 'scheduled' },
  { title: 'Cancelado', value: 'canceled' },
  { title: 'Publicado', value: 'published' },
]

export const NETWORK_OPTIONS: SelectOption[] = [
  { title: 'TikTok', value: 'tiktok' },
  { title: 'Instagram', value: 'instagram' },
  { title: 'Facebook', value: 'facebook' },
  { title: 'LinkedIn', value: 'linkedin' },
  { title: 'Outra', value: 'other' },
]
