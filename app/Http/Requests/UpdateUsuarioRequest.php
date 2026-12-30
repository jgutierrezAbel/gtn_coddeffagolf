<?php

namespace App\Http\Requests;

use App\Models\Perfil;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->perfil?->nombre === 'Administrador';
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $usuario = $this->route('usuario');
        $usuarioId = is_object($usuario) ? $usuario->id : $usuario;

        return [
            'nombre' => ['required', 'string', 'max:150'],
            'correo' => [
                'required',
                'email',
                'max:150',
                Rule::unique('usuarios', 'correo')->ignore($usuarioId),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'perfil_id' => ['required', 'exists:perfiles,id'],
            'estado' => ['required', 'in:activo,inactivo'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $usuario = $this->route('usuario');
            $authUser = $this->user();

            if (! $usuario || ! $authUser || $usuario->id !== $authUser->id) {
                return;
            }

            $perfilAdminId = Perfil::where('nombre', 'Administrador')->value('id');

            if ((int) $this->input('perfil_id') !== (int) $perfilAdminId) {
                $validator->errors()->add('perfil_id', 'No puede cambiar su propio perfil.');
            }

            if ($this->input('estado') !== 'activo') {
                $validator->errors()->add('estado', 'No puede desactivar su propia cuenta.');
            }
        });
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 150 caracteres.',
            'correo.required' => 'El correo es obligatorio.',
            'correo.email' => 'El correo debe tener un formato válido.',
            'correo.max' => 'El correo no puede superar los 150 caracteres.',
            'correo.unique' => 'Este correo ya está registrado.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmación de contraseña no coincide.',
            'perfil_id.required' => 'El perfil es obligatorio.',
            'perfil_id.exists' => 'El perfil seleccionado no es válido.',
            'estado.required' => 'El estado es obligatorio.',
            'estado.in' => 'El estado seleccionado no es válido.',
        ];
    }
}
