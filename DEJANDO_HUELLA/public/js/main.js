// Archivo JavaScript principal para Dejando Huella
document.addEventListener('DOMContentLoaded', function() {
    
    console.log('Dejando Huella - Sistema cargado correctamente');
    
    // ===== ZOOM EN IMÁGENES DE PRODUCTO =====
    const imagenPrincipal = document.getElementById('imagen-principal');
    if (imagenPrincipal) {
        imagenPrincipal.addEventListener('click', function() {
            // Crear overlay para zoom
            const overlay = document.createElement('div');
            overlay.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0, 0, 0, 0.9);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 9999;
                cursor: pointer;
            `;
            
            const imgZoom = document.createElement('img');
            imgZoom.src = this.src;
            imgZoom.style.cssText = `
                max-width: 90%;
                max-height: 90%;
                object-fit: contain;
            `;
            
            overlay.appendChild(imgZoom);
            document.body.appendChild(overlay);
            
            // Cerrar al hacer clic
            overlay.addEventListener('click', function() {
                document.body.removeChild(overlay);
            });
        });
    }
    
    // ===== VALIDACIÓN DE FORMULARIO DE CHECKOUT =====
    const formCheckout = document.getElementById('form-checkout');
    if (formCheckout) {
        formCheckout.addEventListener('submit', function(e) {
            const nombre = document.getElementById('nombre').value.trim();
            const email = document.getElementById('email').value.trim();
            const telefono = document.getElementById('telefono').value.trim();
            const direccion = document.getElementById('direccion').value.trim();
            
            // Validar que no estén vacíos
            if (!nombre || !email || !telefono || !direccion) {
                e.preventDefault();
                alert('Por favor completa todos los campos obligatorios.');
                return false;
            }
            
            // Validar formato de email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                alert('Por favor ingresa un correo electrónico válido.');
                return false;
            }
            
            // Validar teléfono (solo números y guiones)
            const telefonoRegex = /^[0-9\-\+\s\(\)]+$/;
            if (!telefonoRegex.test(telefono)) {
                e.preventDefault();
                alert('Por favor ingresa un número de teléfono válido.');
                return false;
            }
            
            // Si todo está bien, confirmar
            return confirm('¿Confirmar pedido con los datos proporcionados?');
        });
    }
    
    // ===== ACTUALIZAR SUBTOTALES EN CARRITO EN TIEMPO REAL =====
    const inputsCantidad = document.querySelectorAll('.input-cantidad');
    inputsCantidad.forEach(input => {
        input.addEventListener('change', function() {
            let cantidad = parseInt(this.value);
            
            // Validar cantidad
            if (cantidad < 1 || isNaN(cantidad)) {
                this.value = 1;
                cantidad = 1;
            } else if (cantidad > 10) {
                this.value = 10;
                cantidad = 10;
                alert('Cantidad máxima: 10 unidades por producto');
            }
            
            // Actualizar subtotal visual (opcional, se recalcula al enviar)
            const fila = this.closest('tr');
            if (fila) {
                const precio = parseFloat(fila.querySelector('td:nth-child(2)').textContent.replace('$', '').replace(',', ''));
                const subtotalCell = fila.querySelector('.subtotal');
                if (subtotalCell && !isNaN(precio)) {
                    const nuevoSubtotal = precio * cantidad;
                    subtotalCell.textContent = '$' + nuevoSubtotal.toFixed(2);
                }
            }
        });
        
        // Prevenir valores negativos
        input.addEventListener('keypress', function(e) {
            if (e.key === '-' || e.key === '+' || e.key === 'e') {
                e.preventDefault();
            }
        });
    });
    
    // ===== CONFIRMACIÓN AL AGREGAR AL CARRITO =====
    const formAgregar = document.querySelector('.formulario-agregar');
    if (formAgregar) {
        formAgregar.addEventListener('submit', function(e) {
            const talla = document.getElementById('talla').value;
            const color = document.getElementById('color').value;
            const cantidad = document.getElementById('cantidad').value;
            
            if (!talla || !color) {
                e.preventDefault();
                alert('Por favor selecciona talla y color antes de agregar al carrito.');
                return false;
            }
            
            // Confirmación visual (opcional)
            console.log(`Agregando al carrito: Talla ${talla}, Color ${color}, Cantidad ${cantidad}`);
        });
    }
    
    // ===== ANIMACIÓN SUAVE AL HACER SCROLL =====
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // ===== CONFIRMACIÓN ANTES DE ELIMINAR DEL CARRITO =====
    const botonesEliminar = document.querySelectorAll('.btn-eliminar');
    botonesEliminar.forEach(boton => {
        boton.addEventListener('click', function(e) {
            if (!confirm('¿Estás seguro de que deseas eliminar este producto del carrito?')) {
                e.preventDefault();
                return false;
            }
        });
    });
    
    // ===== VALIDAR SELECTS EN DETALLE DE PRODUCTO =====
    const selectTalla = document.getElementById('talla');
    const selectColor = document.getElementById('color');
    
    if (selectTalla && selectColor) {
        selectTalla.addEventListener('change', function() {
            if (this.value) {
                this.style.borderColor = '#d4af37';
            }
        });
        
        selectColor.addEventListener('change', function() {
            if (this.value) {
                this.style.borderColor = '#d4af37';
            }
        });
    }
    
    // ===== CONTADOR DE CARACTERES PARA TEXTAREA =====
    const textareas = document.querySelectorAll('textarea');
    textareas.forEach(textarea => {
        textarea.addEventListener('input', function() {
            const maxLength = this.getAttribute('maxlength');
            if (maxLength) {
                const contador = document.createElement('small');
                contador.textContent = `${this.value.length}/${maxLength} caracteres`;
                contador.style.cssText = 'display: block; margin-top: 5px; color: #666;';
                
                // Eliminar contador anterior si existe
                const contadorAnterior = this.parentElement.querySelector('small');
                if (contadorAnterior) {
                    contadorAnterior.remove();
                }
                
                this.parentElement.appendChild(contador);
            }
        });
    });
    
    // ===== MOSTRAR/OCULTAR MENSAJE DE ÉXITO =====
    const mensajeExito = document.querySelector('.mensaje-exito');
    if (mensajeExito) {
        setTimeout(() => {
            mensajeExito.style.opacity = '0';
            setTimeout(() => {
                mensajeExito.remove();
            }, 500);
        }, 5000);
    }
    
    // ===== PREVENIR ENVÍO MÚLTIPLE DE FORMULARIOS =====
    const formularios = document.querySelectorAll('form');
    formularios.forEach(form => {
        let enviando = false;
        form.addEventListener('submit', function(e) {
            if (enviando) {
                e.preventDefault();
                return false;
            }
            enviando = true;
            
            // Deshabilitar botón de envío
            const botonSubmit = this.querySelector('button[type="submit"]');
            if (botonSubmit) {
                botonSubmit.disabled = true;
                botonSubmit.textContent = 'Procesando...';
            }
        });
    });
    
    // ===== LAZY LOADING PARA IMÁGENES =====
    const imagenes = document.querySelectorAll('img[data-src]');
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                observer.unobserve(img);
            }
        });
    });
    
    imagenes.forEach(img => imageObserver.observe(img));
    
    console.log('✓ Todas las funcionalidades JavaScript cargadas');
});

// ===== FUNCIÓN PARA FORMATEAR PRECIOS =====
function formatearPrecio(precio) {
    return new Intl.NumberFormat('es-MX', {
        style: 'currency',
        currency: 'MXN'
    }).format(precio);
}

// ===== FUNCIÓN PARA VALIDAR EMAIL =====
function validarEmail(email) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
}

// ===== FUNCIÓN PARA VALIDAR TELÉFONO =====
function validarTelefono(telefono) {
    const regex = /^[0-9\-\+\s\(\)]{10,}$/;
    return regex.test(telefono);
}
