<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class PasswordResetController extends Controller
{
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_LINK_SENT) {
            return response()->json(['message' => 'Link de recuperação enviado']);
        }

        return response()->json([
            'message' => 'Não foi possível enviar o link.',
            'errors' => [
                'email' => ['Não encontramos nenhum usuário com esse e-mail.']
            ]
        ], 422);
    }
    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => bcrypt($password)
                ])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return response()->json(['message' => 'Senha redefinida com sucesso.']);
        }


        return response()->json([
            'message' => 'Não foi possível redefinir a senha.',
            'errors' => [
                'token' => ['O link de recuperação é inválido ou já expirou.']
            ]
        ], 422);
    }
}
