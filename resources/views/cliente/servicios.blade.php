@extends('layouts.cliente')

@section('title', 'Servicios | Papelería JEHA')

@section('content')

@php
    function iconoServicio($nombre, $tipo = null) {
        $texto = strtolower(($nombre ?? '') . ' ' . ($tipo ?? ''));

        if (str_contains($texto, 'corte')) return 'bi-scissors';
        if (str_contains($texto, 'impres')) return 'bi-printer';
        if (str_contains($texto, 'copi')) return 'bi-files';
        if (str_contains($texto, 'captura')) return 'bi-keyboard';
        if (str_contains($texto, 'document')) return 'bi-file-earmark-text';
        if (str_contains($texto, 'fot')) return 'bi-camera';
        if (str_contains($texto, 'engargol')) return 'bi-journal-richtext';
        if (str_contains($texto, 'etiqueta')) return 'bi-tag';
        if (str_contains($texto, 'dise')) return 'bi-vector-pen';
        if (str_contains($texto, 'laminad')) return 'bi-layers';
        if (str_contains($texto, 'internet')) return 'bi-wifi';

        return 'bi-tools';
    }
@endphp

<div class="hero-papeleria">
    <div class="hero-minitexto">Servicios disponibles</div>

    <div class="hero-titulo">
        Soluciones rápidas para escuela, oficina y trámites
    </div>

    <div class="hero-texto">
        Consulta nuestros servicios de impresión, copias, corte, captura de documentos
        y otros trabajos que ofrece la papelería.
    </div>

    <div class="hero-botones">
        <a href="#servicios" class="btn-principal">
            <i class="bi bi-tools"></i>
            Ver servicios
        </a>

        <a href="{{ route('cliente.productos') }}" class="btn-secundario">
            <i class="bi bi-box-seam"></i>
            Ver productos
        </a>
    </div>
</div>

<div class="promo-strip">
    <h3>Servicios visuales y fáciles de consultar</h3>
    <p>
        Cada servicio puede tener un icono representativo como tijeras, impresora, archivos o cámara.
    </p>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="cliente-card resumen-card">
            <div class="resumen-top">
                <div class="resumen-titulo">Servicios disponibles</div>
                <div class="resumen-icono">
                    <i class="bi bi-tools"></i>
                </div>
            </div>

            <div class="resumen-numero">{{ count($servicios) }}</div>
            <div class="resumen-texto">Servicios visibles para el cliente.</div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="cliente-card resumen-card">
            <div class="resumen-top">
                <div class="resumen-titulo">Tipos de servicio</div>
                <div class="resumen-icono">
                    <i class="bi bi-list-ul"></i>
                </div>
            </div>

            <div class="resumen-numero">
                {{ collect($servicios)->pluck('tipo')->unique()->count() }}
            </div>

            <div class="resumen-texto">Variedad de atenciones en la papelería.</div>
        </div>
    </div>
</div>

<div class="seccion-titulo" id="servicios">Catálogo de servicios</div>
<div class="seccion-subtitulo">Precios y tipos de servicios que ofrece la papelería.</div>

@if(count($servicios) > 0)

    <div class="row g-4">
        @foreach($servicios as $servicio)
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="cliente-card servicio-card">
                    <div class="servicio-superior">
                        <div class="servicio-icono">
                            <i class="bi {{ iconoServicio($servicio->nombre ?? '', $servicio->tipo ?? '') }}"></i>
                        </div>

                        <div class="stock-badge">
                            Servicio
                        </div>
                    </div>

                    <div class="servicio-tipo">
                        {{ $servicio->tipo ?? 'Sin tipo' }}
                    </div>

                    <div class="servicio-nombre">
                        {{ $servicio->nombre ?? 'Servicio' }}
                    </div>

                    <div class="servicio-descripcion">
                        <i class="bi bi-info-circle"></i>
                        Atención disponible en papelería
                    </div>

                    <div class="servicio-precio">
                        ${{ number_format($servicio->precio, 2) }}
                    </div>

                    <div class="servicio-footer">
                        <span class="text-muted small">
                            ID: {{ $servicio->id_servicio }}
                        </span>

                        <a href="javascript:void(0)" class="btn-detalle">
                            Consultar
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

@else

    <div class="empty-state">
        <i class="bi bi-tools"></i>
        <h4>No hay servicios registrados</h4>
        <p>Aún no se muestran servicios para el cliente.</p>
    </div>

@endif

@endsection