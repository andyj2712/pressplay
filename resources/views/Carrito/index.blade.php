@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4 text-center retro-text">🛒 Carrito de Compras</h1>

    {{-- Mensajes flash de Laravel (pueden ser para otras acciones) --}}
    @if (session('success'))
        <div class="alert alert-success success-message" id="general-success-message">
            &#9989; {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger error-message" id="general-error-message">
            &#10060; {{ session('error') }}
        </div>
    @endif

    {{-- Contenedor para mensajes que se mostrarán por AJAX --}}
    <div id="ajax-message-container" style="margin-bottom: 20px;"></div>

    @if (count($carrito) > 0)
        <div class="table-container">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>🎯 Juego</th>
                        <th>💰 Precio Unitario</th>
                        <th>📦 Cantidad</th>
                        <th>💵 Subtotal</th>
                        <th>💥 Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($carrito as $id => $item)
                        <tr>
                            <td>{{ $item['nombre'] }}</td>
                            <td>${{ number_format($item['precio'], 2) }}</td>
                            <td>
                                {{-- FORMULARIO PARA ACTUALIZAR CANTIDAD --}}
                                <form action="{{ route('carrito.actualizar', $id) }}" method="POST" class="d-flex align-items-center justify-content-center">
                                    @csrf
                                    @method('PUT')
                                    <input type="number"
                                           name="cantidad"
                                           value="{{ $item['cantidad'] }}"
                                           min="1"
                                           class="form-control w-25 text-center quantity-input-cart"
                                           aria-label="Cantidad">
                                    <button type="submit" class="gaming-btn btn-update-custom ms-2">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                </form>
                            </td>
                            <td>${{ number_format($item['precio'] * $item['cantidad'], 2) }}</td>
                            <td>
                                <form action="{{ route('carrito.eliminar', $id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="gaming-btn btn-delete-custom" onclick="return confirm('¿Eliminar este artículo?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end" style="font-weight: bold; font-size: 1.2rem; color: #1f2937;">Total</td>
                        <td colspan="2" class="text-start" style="font-weight: bold; font-size: 1.2rem; color: #1f2937;">${{ number_format($total ?? 0, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Nuevo contenedor flexible para el campo de nombre (izquierda) y todos los botones (derecha) --}}
        <div class="d-flex flex-wrap justify-content-between items-center mt-6 gap-3">
            {{-- Sección para el campo de nombre del cliente --}}
            <div class="w-full md:w-auto max-w-xs md:max-w-none">
                {{-- CAMBIO CLAVE AQUÍ: Usamos flex-col para apilar label e input --}}
                <div class="flex flex-col">
                    <label for="cliente_nombre" class="text-gray-700 text-sm font-semibold mb-2 retro-text">Tu Nombre para la Factura:</label>
                    <input type="text"
                           class="shadow-sm appearance-none border border-gray-300 rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-100"
                           id="cliente_nombre"
                           name="nombre_cliente"
                           placeholder="Ingresa tu nombre completo"
                           required>
                </div>
            </div>

            {{-- Contenedor principal de los botones (todos juntos, alineados a la derecha) --}}
            <div class="d-flex justify-content-end gap-3 flex-wrap">
                {{-- Botón de Vaciar Carrito --}}
                <form action="{{ route('carrito.vaciar') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="gaming-btn btn-warning" onclick="return confirm('¿Estás seguro de que quieres vaciar todo el carrito? Esta acción es irreversible.')">🗑️ Vaciar Carrito</button>
                </form>

                {{-- Botón de Volver al Catálogo --}}
                <a href="{{ route('catalogo.index') }}" class="gaming-btn btn-info">🎮 Volver al Catálogo</a>

                {{-- Formulario y botón de Proceder al Pago --}}
                <form id="payment_form">
                    @csrf
                    <button type="submit" class="gaming-btn btn-success" id="proceed_to_payment_btn">💰 Proceder al Pago</button>
                </form>
            </div>
        </div>

    @else
        <div class="no-data-container bg-main p-6">
            <p class="no-data">🎮 Tu carrito está vacío. ¡Es hora de explorar nuestros juegos! 🎮</p>
            <div class="mt-3 text-center">
                <a href="{{ route('catalogo.index') }}" class="gaming-btn btn-info">🚀 Ir al Catálogo</a>
            </div>
        </div>
    @endif
</div>

<style>
    /* Asegúrate de importar la fuente 'Press Start 2P' en layouts/app.blade.php o aquí si es solo para esta página */
    /* Ejemplo de cómo importar desde Google Fonts, si no lo has hecho ya: */
    @import url('https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap');

    .retro-text {
        font-family: 'Press Start 2P', cursive;
        /* Puedes ajustar el tamaño o el color si es necesario para que se vea bien con esta fuente */
        /* font-size: 1.5rem; */ /* Descomenta y ajusta si quieres hacer el label más grande */
    }

    .gaming-btn {
        padding: 8px 16px;
        text-decoration: none;
        color: white;
        border-radius: 8px;
        font-size: 14px;
        font-weight: bold;
        border: 2px solid;
        transition: all 0.3s ease;
        display: inline-block;
        text-transform: uppercase;
        font-family: 'Press Start 2P', cursive;
        font-size: 10px; /* Mantener según diseño original de botones */
        
        /* AÑADIDO PARA IGUALAR TAMAÑO */
        min-width: 180px; /* Ajusta este valor según el botón con el texto más largo */
        text-align: center; /* Centrar el texto dentro del botón */
        box-sizing: border-box; /* Incluir padding y border en el tamaño total */
    }
</style>

<script>
    // Aseguramos que el script se ejecute cuando el DOM esté completamente cargado
    document.addEventListener('DOMContentLoaded', function() {
        const paymentForm = document.getElementById('payment_form');
        const proceedButton = document.getElementById('proceed_to_payment_btn');
        const messageContainer = document.getElementById('ajax-message-container');
        const clienteNombreInput = document.getElementById('cliente_nombre'); // Referencia al nuevo campo

        // Función auxiliar para mostrar mensajes
        function showMessage(type, message) {
            messageContainer.innerHTML = `<div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${type === 'success' ? '&#9989;' : '&#10060;'} ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>`;
            // Asegurarse de que el mensaje sea visible desplazándose a él si está fuera de la vista
            messageContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        // Si existen mensajes flash de Laravel, los removemos para que los mensajes AJAX no se dupliquen o se pisen.
        const generalSuccess = document.getElementById('general-success-message');
        const generalError = document.getElementById('general-error-message');
        if (generalSuccess) generalSuccess.remove();
        if (generalError) generalError.remove();

        // Solo si el formulario y el botón existen en la página
        if (paymentForm && proceedButton && clienteNombreInput) {
            paymentForm.addEventListener('submit', function(event) {
                event.preventDefault(); // ¡PREVIENE EL ENVÍO NORMAL DEL FORMULARIO!

                // Validar el campo de nombre antes de enviar
                if (clienteNombreInput.value.trim() === '') {
                    showMessage('danger', 'Por favor, ingresa tu nombre para proceder con el pago.');
                    clienteNombreInput.focus(); // Pone el foco en el campo vacío
                    return; // Detiene el envío del formulario
                }

                // Deshabilita el botón y muestra un spinner para feedback al usuario
                proceedButton.disabled = true;
                proceedButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Procesando...';
                messageContainer.innerHTML = ''; // Limpia mensajes anteriores

                // Prepara los datos a enviar (incluyendo el nombre del cliente)
                const dataToSend = {
                    nombre_cliente: clienteNombreInput.value.trim(),
                };

                // Realiza la petición AJAX usando la API Fetch
                fetch('{{ route('carrito.pagar') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}' // Envía el token CSRF para Laravel
                    },
                    body: JSON.stringify(dataToSend) // Envía el objeto con el nombre del cliente
                })
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(errorData => {
                            throw new Error(errorData.error || 'Ocurrió un error inesperado al procesar el pago.');
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        showMessage('success', data.success);

                        // PASO 1: Iniciar la descarga del PDF
                        if (data.download_url) {
                            const link = document.createElement('a');
                            link.href = data.download_url;
                            link.download = data.download_url.split('/').pop() || 'factura.pdf';
                            document.body.appendChild(link);
                            link.click();
                            document.body.removeChild(link);
                        }

                        // PASO 2: Redirigir la página después de un breve retraso
                        setTimeout(() => {
                            window.location.href = data.redirect_url;
                        }, 1500); // Retraso de 1.5 segundos para permitir que la descarga se inicie
                    } else if (data.error) {
                        showMessage('danger', data.error);
                    }
                })
                .catch(error => {
                    console.error('Error en la petición AJAX:', error);
                    showMessage('danger', error.message || 'Error desconocido al procesar el pago. Revisa la consola.');
                })
                .finally(() => {
                    proceedButton.disabled = false; // Vuelve a habilitar el botón
                    proceedButton.innerHTML = '💰 Proceder al Pago'; // Restaura el texto original del botón
                });
            });
        } else {
            console.warn('Elementos del formulario de pago no encontrados. Verifique IDs.');
        }
    });

    // Mensaje para confirmar que el script se cargó
    console.log('Script de carrito.index cargado y listeners configurados.');
</script>
@endsection
