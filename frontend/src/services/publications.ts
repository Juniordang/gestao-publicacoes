import api from './api'

export interface Publication {
  id: number
  title: string
  content: string
  created_at: string
  status: string
  social_network: string
  user_id: string
  scheduled_at: string
  published_at: string
}

export const PublicationService = {
  async getAll(): Promise<Publication[]> {
    const response = await api.get<Publication[]>('/publications')
    return response.data
  },
}
