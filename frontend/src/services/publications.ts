import api from './api'

export interface Publication {
  id: number
  title: string
  content: string
  status: string
  social_network: string
  user_id?: number
  scheduled_at?: string
  published_at?: string
  created_at: string
}

export interface CreatePublicationDto {
  title: string
  content: string
  status: string
  social_network: string
  scheduled_at?: string
}

export const PublicationService = {
  async getAll(page: number = 1): Promise<Publication[]> {
    const response = await api.get<Publication[]>('/publications', {
      params: { page: page },
    })
    return response.data
  },

  async create(data: CreatePublicationDto): Promise<Publication> {
    const response = await api.post<Publication>('/publications', data)
    return response.data
  },

  async update(id: number, data: CreatePublicationDto): Promise<Publication> {
    const response = await api.put<Publication>(`/publications/${id}`, data)
    return response.data
  },

  async delete(id: number): Promise<void> {
    await api.delete(`/publications/${id}`)
  },
}
