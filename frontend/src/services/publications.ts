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

export interface PublicationDto {
  data: Publication[]
  current_page: number
  last_page: number
  total: number
}

export interface SavePublicationDto {
  title: string
  content: string
  status: string
  social_network: string
  scheduled_at?: string | null
}

interface FetchParams {
  page?: number
  status?: string | null
  social_network?: string | null
  search?: string | null
  start_date?: string | null
  end_date?: string | null
}

export const PublicationService = {
  async getAll(params: FetchParams = {}): Promise<PublicationDto> {
    const response = await api.get('/publications', {
      params,
    })
    return response.data
  },

  async create(data: SavePublicationDto): Promise<Publication> {
    const response = await api.post<Publication>('/publications', data)
    return response.data
  },

  async update(id: number, data: SavePublicationDto): Promise<Publication> {
    const response = await api.put<Publication>(`/publications/${id}`, data)
    return response.data
  },

  async delete(id: number): Promise<void> {
    await api.delete(`/publications/${id}`)
  },
}

export const DashboardService = {
  getDashboardData() {
    return api.get('/dashboard')
  },
}
