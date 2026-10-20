@foreach($config['fields'] as $field)

    @if(
        $modulo === 'ticket' &&
        $field === 'total'
    )
        @continue
    @endif


    <div class="mb-3">

        <label class="form-label fw-semibold">

            {{ $labels[$field] ?? $field }}

        </label>


        @if(isset($config['fks'][$field]))

            <select
                name="{{ $field }}"
                class="form-select"
                required
            >

                <option value="">
                    Selecciona una opción
                </option>


                @foreach(
                    $options[$field] ?? []
                    as $option
                )

                    <option
                        value="{{ $option['id'] }}"
                        @selected(
                            old(
                                $field,
                                $registro?->{$field}
                            )
                            ==
                            $option['id']
                        )
                    >

                        {{ $option['nombre'] }}

                    </option>

                @endforeach

            </select>


        @else

            @php

                $esPrecio =
                    in_array(
                        $field,
                        [
                            'precio',
                            'precio_venta',
                            'precio_entrada'
                        ]
                    );

                $esCantidad =
                    $field === 'cantidad';

                $esFecha =
                    $field === 'fecha';

                $esTexto =
                    !$esPrecio &&
                    !$esCantidad &&
                    !$esFecha;

            @endphp


            <input
                class="form-control"
                name="{{ $field }}"

                type="{{
                    $esFecha
                        ? 'date'
                        : (
                            $esPrecio || $esCantidad
                                ? 'number'
                                : 'text'
                        )
                }}"

                @if($esPrecio)
                    step="0.01"
                    min="0"
                @elseif($esCantidad)
                    step="1"
                    min="1"
                @endif

                @if($esTexto)
                    oninput="
                        this.value =
                        this.value.toLocaleLowerCase('es-MX');
                    "
                    autocapitalize="none"
                    autocomplete="off"
                    spellcheck="false"
                    style="text-transform: lowercase;"
                @endif

                value="{{
                    old(
                        $field,
                        $registro?->{$field}
                        ??
                        (
                            $esFecha
                                ? date('Y-m-d')
                                : ''
                        )
                    )
                }}"

                {{
                    $field === 'apellido_materno'
                        ? ''
                        : 'required'
                }}
            >

        @endif

    </div>

@endforeach