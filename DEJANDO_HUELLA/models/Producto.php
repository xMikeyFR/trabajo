<?php
require_once 'config/database.php';

class Producto {
    private $db;
    private $conn;
    
    public function __construct() {
        $this->db = Database::getInstance();
        $this->conn = $this->db->getConnection();
    }
    
    /**
     * Obtener todos los productos activos
     */
    public function obtenerTodos() {
        $sql = "SELECT 
                    p.id,
                    p.nombre,
                    p.slug,
                    p.descripcion,
                    p.descripcion_corta,
                    p.precio,
                    p.precio_anterior,
                    p.stock_total,
                    p.imagen_principal,
                    p.tipo_producto,
                    p.activo,
                    p.destacado,
                    p.nuevo,
                    m.nombre AS marca,
                    c.nombre AS categoria,
                    c.slug AS categoria_slug
                FROM productos p
                INNER JOIN marcas m ON p.marca_id = m.id
                INNER JOIN categorias c ON p.categoria_id = c.id
                WHERE p.activo = 1
                ORDER BY p.destacado DESC, p.fecha_creacion DESC";
        
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Obtener un producto por ID
     */
    public function obtenerPorId($id) {
        $sql = "SELECT 
                    p.*,
                    m.nombre AS marca,
                    c.nombre AS categoria,
                    c.slug AS categoria_slug
                FROM productos p
                INNER JOIN marcas m ON p.marca_id = m.id
                INNER JOIN categorias c ON p.categoria_id = c.id
                WHERE p.id = ? AND p.activo = 1";
        
        $producto = $this->db->fetchOne($sql, [$id]);
        
        if ($producto) {
            // Obtener tallas disponibles
            $producto['tallas'] = $this->obtenerTallasPorProducto($id);
            
            // Obtener colores disponibles
            $producto['colores'] = $this->obtenerColoresPorProducto($id);
            
            // Obtener imágenes adicionales
            $producto['imagenes_adicionales'] = $this->obtenerImagenesPorProducto($id);
        }
        
        return $producto;
    }
    
    /**
     * Obtener productos por categoría
     */
    public function obtenerPorCategoria($categoriaSlug) {
        $sql = "SELECT 
                    p.id,
                    p.nombre,
                    p.slug,
                    p.descripcion_corta,
                    p.precio,
                    p.precio_anterior,
                    p.stock_total,
                    p.imagen_principal,
                    p.destacado,
                    p.nuevo,
                    m.nombre AS marca,
                    c.nombre AS categoria
                FROM productos p
                INNER JOIN marcas m ON p.marca_id = m.id
                INNER JOIN categorias c ON p.categoria_id = c.id
                WHERE c.slug = ? AND p.activo = 1
                ORDER BY p.destacado DESC, p.fecha_creacion DESC";
        
        return $this->db->fetchAll($sql, [$categoriaSlug]);
    }
    
    /**
     * Obtener productos por tipo (calzado, ropa, accesorio)
     */
    public function obtenerPorTipo($tipo) {
        $sql = "SELECT 
                    p.id,
                    p.nombre,
                    p.slug,
                    p.descripcion_corta,
                    p.precio,
                    p.imagen_principal,
                    m.nombre AS marca
                FROM productos p
                INNER JOIN marcas m ON p.marca_id = m.id
                WHERE p.tipo_producto = ? AND p.activo = 1
                ORDER BY p.fecha_creacion DESC";
        
        return $this->db->fetchAll($sql, [$tipo]);
    }
    
    /**
     * Obtener productos destacados
     */
    public function obtenerDestacados($limite = 8) {
        $sql = "SELECT 
                    p.id,
                    p.nombre,
                    p.slug,
                    p.precio,
                    p.imagen_principal,
                    m.nombre AS marca
                FROM productos p
                INNER JOIN marcas m ON p.marca_id = m.id
                WHERE p.destacado = 1 AND p.activo = 1
                ORDER BY p.fecha_creacion DESC
                LIMIT ?";
        
        return $this->db->fetchAll($sql, [$limite]);
    }
    
    /**
     * Obtener tallas de un producto
     */
    public function obtenerTallasPorProducto($productoId) {
        $sql = "SELECT id, talla, sistema, stock 
                FROM producto_tallas 
                WHERE producto_id = ? AND stock > 0
                ORDER BY talla ASC";
        
        return $this->db->fetchAll($sql, [$productoId]);
    }
    
    /**
     * Obtener colores de un producto
     */
    public function obtenerColoresPorProducto($productoId) {
        $sql = "SELECT id, color, codigo_hex, stock 
                FROM producto_colores 
                WHERE producto_id = ? AND stock > 0";
        
        return $this->db->fetchAll($sql, [$productoId]);
    }
    
    /**
     * Obtener imágenes adicionales de un producto
     */
    public function obtenerImagenesPorProducto($productoId) {
        $sql = "SELECT ruta_imagen 
                FROM producto_imagenes 
                WHERE producto_id = ?
                ORDER BY orden ASC";
        
        return $this->db->fetchAll($sql, [$productoId]);
    }
    
    /**
     * Buscar productos por texto
     */
    public function buscar($termino) {
        $sql = "SELECT 
                    p.id,
                    p.nombre,
                    p.slug,
                    p.precio,
                    p.imagen_principal,
                    m.nombre AS marca
                FROM productos p
                INNER JOIN marcas m ON p.marca_id = m.id
                WHERE (p.nombre LIKE ? OR p.descripcion LIKE ? OR m.nombre LIKE ?)
                AND p.activo = 1
                ORDER BY p.destacado DESC
                LIMIT 20";
        
        $busqueda = "%{$termino}%";
        return $this->db->fetchAll($sql, [$busqueda, $busqueda, $busqueda]);
    }
}
?>
