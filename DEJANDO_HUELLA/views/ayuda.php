<?php 
$titulo = 'Ayuda y Contacto';
include 'views/layouts/header.php'; 
?>

<div class="contenedor">
    <h1>Ayuda y Contacto</h1>
    
    <div class="ayuda-contenido">
        <section class="ayuda-seccion">
            <h2>Información de contacto</h2>
            <p><strong>Email:</strong> contacto@dejandohuella.com</p>
            <p><strong>Teléfono:</strong> +52 747 123 4567</p>
            <p><strong>Horario:</strong> Lunes a Sábado, 9:00 AM - 7:00 PM</p>
        </section>
        
        <section class="ayuda-seccion">
            <h2>Ubicación</h2>
            <p>Chilapa de Álvarez, Guerrero, México</p>
            <div class="mapa-contenedor">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d30421.123456789!2d-99.1234567!3d17.5678901!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTfCsDM0JzA0LjQiTiA5OcKwMDcnMjQuNCJX!5e0!3m2!1ses!2smx!4v1234567890123!5m2!1ses!2smx"
                    width="100%" 
                    height="400" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
        </section>
        
        <section class="ayuda-seccion">
            <h2>Preguntas frecuentes</h2>
            <div class="faq">
                <h3>¿Cuál es el tiempo de envío?</h3>
                <p>Los envíos se realizan en un plazo de 3 a 5 días hábiles dentro de México.</p>
                
                <h3>¿Puedo hacer cambios o devoluciones?</h3>
                <p>Sí, aceptamos cambios dentro de los primeros 15 días posteriores a la compra.</p>
                
                <h3>¿Qué métodos de pago aceptan?</h3>
                <p>Actualmente aceptamos pagos mediante PayPal.</p>
            </div>
        </section>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>
