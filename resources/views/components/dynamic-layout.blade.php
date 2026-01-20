<?php
    // 1. Capturamos o role
    $type = Auth::user()->type;

    // 2. Definimos qual arquivo carregar baseado no role
    // Usamos 'match' (PHP 8) ou switch para definir a string do caminho
    $layoutName = match ($type) {
        'admin'     => 'site.layouts.admin',      // resources/views/site/layouts/admin.blade.php
        'moderador' => 'site.layouts.moderador',  // resources/views/site/layouts/moderador.blade.php
        'aluno'     => 'site.layouts.aluno',      // resources/views/site/layouts/aluno.blade.php
        default     => 'site.layouts.aluno',      // Fallback de segurança
    };
?>

@extends($layoutName)

@section('content')
    {{ $slot }}
@endsection