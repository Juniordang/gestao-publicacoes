import api from './api'

export interface ReqUser {
  email: string
  password: string
}

export interface LoginRes {
  access_token: string
  token_type: string
}

export const AuthService = {
  async login(payload: ReqUser): Promise<LoginRes> {
    const response = await api.post<LoginRes>('/login', payload)
    return response.data
  },

  async logout(token: string | null) {
    return await api.post(
      '/logout',
      {},
      {
        headers: {
          Authorization: `Bearer ${token}`,
        },
      },
    )
  },
}

export const sendForgotPassword = async (email: string) => {
  const response = await api.post('/forgot-password', { email })
  return response.data
}

export const resetPassword = async (payload: {
  email: string
  token: string
  password: string
  password_confirmation: string
}) => {
  const response = await api.post('/reset-password', payload)
  return response.data
}
