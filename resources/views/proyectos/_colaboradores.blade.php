<div class="border-top pt-4 mt-4">
    <h2 class="h5 fw-bold mb-1">Asignación de Colaboradores</h2>
    <p class="text-muted small mb-3">Seleccione los usuarios que participarán en el proyecto y su responsabilidad.</p>

    @php
        $erroresColaboradores = collect($errors->keys())
            ->filter(fn ($key) => str_starts_with($key, 'usuarios'))
            ->flatMap(fn ($key) => $errors->get($key));
    @endphp

    @if ($erroresColaboradores->isNotEmpty())
        <div class="alert alert-danger" role="alert">
            @foreach ($erroresColaboradores as $mensaje)
                <div>{{ $mensaje }}</div>
            @endforeach
        </div>
    @endif

    @php
        $filas = old('usuarios', $asignados->map(fn ($u) => [
            'id' => $u->id,
            'responsabilidad' => $u->pivot->responsabilidad,
        ])->values()->all());
    @endphp

    <div class="colaboradores-list" id="colaboradores-list" data-next-index="{{ count($filas) }}">
        @foreach ($filas as $index => $fila)
            <div class="colaborador-row row g-2 align-items-end mb-3">
                <div class="col-12 col-md-7">
                    <label class="form-label">Colaborador</label>
                    <select name="usuarios[{{ $index }}][id]" class="form-select" required>
                        <option value="">Seleccione un colaborador</option>
                        @foreach ($colaboradores as $colaborador)
                            <option value="{{ $colaborador->id }}" @selected((int) ($fila['id'] ?? 0) === $colaborador->id)>
                                {{ $colaborador->nombre }} ({{ $colaborador->perfil->nombre ?? 'Sin perfil' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-10 col-md-4">
                    <label class="form-label">Responsabilidad</label>
                    <select name="usuarios[{{ $index }}][responsabilidad]" class="form-select" required>
                        <option value="coordinador" @selected(($fila['responsabilidad'] ?? '') === 'coordinador')>Coordinador</option>
                        <option value="responsable" @selected(($fila['responsabilidad'] ?? '') === 'responsable')>Responsable</option>
                    </select>
                </div>
                <div class="col-2 col-md-1 d-flex justify-content-end">
                    <button type="button" class="btn btn-outline-danger" data-remove-colaborador title="Quitar colaborador" aria-label="Quitar colaborador">
                        <svg class="app-menu-icon" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true">
                            <path d="M4 4l8 8M12 4l-8 8"/>
                        </svg>
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    <button type="button" class="btn btn-outline-primary btn-sm" id="agregar-colaborador">Agregar colaborador</button>

    <template id="colaborador-template">
        <div class="colaborador-row row g-2 align-items-end mb-3">
            <div class="col-12 col-md-7">
                <label class="form-label">Colaborador</label>
                <select name="usuarios[__INDEX__][id]" class="form-select" required>
                    <option value="">Seleccione un colaborador</option>
                    @foreach ($colaboradores as $colaborador)
                        <option value="{{ $colaborador->id }}">
                            {{ $colaborador->nombre }} ({{ $colaborador->perfil->nombre ?? 'Sin perfil' }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-10 col-md-4">
                <label class="form-label">Responsabilidad</label>
                <select name="usuarios[__INDEX__][responsabilidad]" class="form-select" required>
                    <option value="coordinador">Coordinador</option>
                    <option value="responsable" selected>Responsable</option>
                </select>
            </div>
            <div class="col-2 col-md-1 d-flex justify-content-end">
                <button type="button" class="btn btn-outline-danger" data-remove-colaborador title="Quitar colaborador" aria-label="Quitar colaborador">
                    <svg class="app-menu-icon" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 4l8 8M12 4l-8 8"/>
                    </svg>
                </button>
            </div>
        </div>
    </template>
</div>
