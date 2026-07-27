import axios, { type AxiosInstance, type InternalAxiosRequestConfig } from 'axios'

const API_URL = import.meta.env.VITE_API_BASE_URL

const api: AxiosInstance = axios.create({
  baseURL: API_URL,
  headers: {
    'Content-Type': 'application/json',
    Accept: 'application/json',
  },
})

export interface ApiError {
  isValidationError: boolean
  message: string
  errors: Record<string, string[]>
}

api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response && error.response.status === 422) {
      const { message, errors } = error.response.data

      return Promise.reject({
        isValidationError: true,
        message: message,
        errors: errors || {},
      })
    }

    return Promise.reject({
      isValidationError: false,
      message: 'Ocorreu um erro inesperado. Tente novamente mais tarde.',
      errors: {},
    })
  },
)

api.interceptors.request.use((config: InternalAxiosRequestConfig) => {
  const token = localStorage.getItem('token')
  if (token && config.headers) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
})

export default api
