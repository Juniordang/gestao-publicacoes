import type { Publication } from '@/services/publications'

export const formatSocialNetwork = (network: string) => {
  if (!network) return '-'

  const brands: Record<string, string> = {
    tiktok: 'TikTok',
    linkedin: 'LinkedIn',
    facebook: 'Facebook',
    instagram: 'Instagram',
    other: 'Outra',
  }

  return brands[network.toLowerCase()] || network.charAt(0).toUpperCase() + network.slice(1)
}

export const formatDate = (dateString: string) => {
  if (!dateString) return '-'

  return new Date(dateString).toLocaleDateString('pt-BR', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}

export const getDynamicDate = (item: Publication) => {
  if (item.status === 'scheduled' && item.scheduled_at) {
    return formatDate(item.scheduled_at)
  }
  if (item.status === 'published' && item.published_at) {
    return formatDate(item.published_at)
  }
  return '-'
}

export const translateStatus = (status: string) => {
  const statusMap: Record<string, string> = {
    draft: 'Rascunho',
    scheduled: 'Agendado',
    canceled: 'Cancelado',
    published: 'Publicado',
  }
  return statusMap[status] || status
}

export const getStatusColor = (status: string) => {
  const colorMap: Record<string, string> = {
    draft: 'grey',
    scheduled: 'blue',
    canceled: 'red',
    published: 'green',
  }
  return colorMap[status] || 'grey'
}
