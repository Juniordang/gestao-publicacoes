import axios, { type AxiosInstance, type InternalAxiosRequestConfig } from 'axios'

const api: AxiosInstance = axios.create({
  baseURL: 'http://127.0.0.1:8001/api',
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
