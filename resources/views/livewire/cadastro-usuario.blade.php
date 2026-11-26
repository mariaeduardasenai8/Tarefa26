
<div class="conteudo">


    @if ($successMessage)
        <div class="banner-sucesso" role="status" aria-live="polite">

            <i class="bi bi-check-circle-fill"></i>

            <div class="flex-grow-1">
                <strong>Cadastro realizado!</strong>
                <div>{{ $successMessage }}</div>
            </div>

            <button
                type="button"
                class="btn-close"
                aria-label="Fechar"
                wire:click="$set('successMessage', '')">
            </button>

        </div>
    @endif

    <div class="titulo-secao">
        <h2>Cadastro de Usuários</h2>
        <p>Preencha as informações abaixo para adicionar um novo usuário ao sistema.</p>
    </div>


    <div class="formulario-card">

        <form wire:submit="save">

            <div class="mb-4">
                <label for="name" class="form-label">
                    Nome completo
                </label>

                <input
                    type="text"
                    id="name"
                    class="form-control @error('name') is-invalid @enderror"
                    wire:model="name"
                    placeholder="Digite o nome completo"
                >

                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="email" class="form-label">
                    E-mail
                </label>

                <input
                    type="email"
                    id="email"
                    class="form-control @error('email') is-invalid @enderror"
                    wire:model="email"
                    placeholder="Digite o endereço de e-mail"
                >

                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

         <div class="mb-3">
    <label for="password" class="form-label">Senha:</label>

    <input
        type="password"
        id="password"
        class="form-control"
        wire:model="password"
        placeholder="Digite sua senha"
    >

    @error('password')
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="password_confirmation" class="form-label">
        Confirmar senha:
    </label>

    <input
        type="password"
        id="password_confirmation"
        class="form-control"
        wire:model="password_confirmation"
        placeholder="Digite sua senha novamente"
    >
</div>

            <div class="d-flex justify-content-end">
                <button
                    type="submit"
                    class="btn btn-cadastrar"
                    wire:loading.attr="disabled"
                    wire:target="save"
                >

                    <span wire:loading.remove wire:target="save">
                        <i class="bi bi-check-lg me-2"></i>
                        Cadastrar usuário
                    </span>

                    <span wire:loading wire:target="save">
                        <span class="spinner-border spinner-border-sm me-2"></span>
                        Salvando...
                    </span>

                </button>
            </div>

        </form>

    </div>

</div>
