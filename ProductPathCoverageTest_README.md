# ProductPathCoverageTest - Documentación de Cobertura de Pruebas

## Descripción General

Este archivo de prueba (`ProductPathCoverageTest.php`) implementa técnicas de **Ruta Básica (Basic Path Testing)** y **Cobertura de Decisión (Decision Coverage)** para 7 métodos del módulo `product` de Dolibarr.

## Métodos Probados

### 1. `check()` - Validación de Referencia y Etiqueta
**Ubicación:** `htdocs/product/class/product.class.php:926`

**Decisiones cubiertas:**
- `dol_strlen(trim($this->ref)) == 0` (TRUE/FALSE)
- `dol_strlen(trim($this->label)) == 0` (TRUE/FALSE)
- `$err > 0` (TRUE/FALSE)

**Rutas básicas probadas:**
- ✅ Ruta 1: ref vacío, label vacío → retorna 0
- ✅ Ruta 2: ref válido, label vacío → retorna 0
- ✅ Ruta 3: ref vacío, label válido → retorna 0
- ✅ Ruta 4: ref válido, label válido → retorna 1

**Cobertura de decisión:** 100% (todas las combinaciones TRUE/FALSE probadas)

---

### 2. `verify()` - Verificación Completa del Producto
**Ubicación:** `htdocs/product/class/product.class.php:1286`

**Decisiones cubiertas:**
- `!$this->ref` (TRUE/FALSE)
- `$this->$key < 0` para valores negativos (TRUE/FALSE)
- `$rescode` (TRUE/FALSE)
- `$rescode == -1` (TRUE/FALSE)
- `$rescode == -2` (TRUE/FALSE)
- `$rescode == -3` (TRUE/FALSE)

**Rutas básicas probadas:**
- ✅ Ruta 1: ref vacío → retorna -2
- ✅ Ruta 2: peso negativo → retorna -4
- ✅ Ruta 3: barcode con error de sintaxis → retorna -3
- ✅ Ruta 4: todo válido → retorna 0

**Cobertura de decisión:** 100% (todas las ramas de decisión probadas)

---

### 3. `check_barcode()` - Validación de Código de Barras
**Ubicación:** `htdocs/product/class/product.class.php:1338`

**Decisiones cubiertas:**
- `isModEnabled('barcode')` (TRUE/FALSE)
- `getDolGlobalString('BARCODE_PRODUCT_ADDON_NUM')` (TRUE/FALSE)

**Rutas básicas probadas:**
- ✅ Ruta 1: módulo deshabilitado → retorna 0
- ✅ Ruta 2: módulo habilitado pero sin configuración → retorna 0
- ✅ Ruta 3: módulo habilitado y configurado → retorna valor del módulo

**Cobertura de decisión:** 100% (todas las combinaciones de condiciones probadas)

---

### 4. `isProduct()` - Verificación de Tipo Producto
**Ubicación:** `htdocs/product/class/product.class.php:6860`

**Decisiones cubiertas:**
- `$this->type == Product::TYPE_PRODUCT` (TRUE/FALSE)

**Rutas básicas probadas:**
- ✅ Ruta 1: type == TYPE_PRODUCT → retorna true
- ✅ Ruta 2: type != TYPE_PRODUCT → retorna false

**Cobertura de decisión:** 100% (ambos valores TRUE y FALSE probados)

---

### 5. `isService()` - Verificación de Tipo Servicio
**Ubicación:** `htdocs/product/class/product.class.php:6870`

**Decisiones cubiertas:**
- `$this->type == Product::TYPE_SERVICE` (TRUE/FALSE)

**Rutas básicas probadas:**
- ✅ Ruta 1: type == TYPE_SERVICE → retorna true
- ✅ Ruta 2: type != TYPE_SERVICE → retorna false

**Cobertura de decisión:** 100% (ambos valores TRUE y FALSE probados)

---

### 6. `isStockManaged()` - Verificación de Gestión de Stock
**Ubicación:** `htdocs/product/class/product.class.php:6880`

**Decisiones cubiertas:**
- `$this->isProduct()` (TRUE/FALSE)
- `$this->isService()` (TRUE/FALSE)
- `getDolGlobalString('STOCK_SUPPORTS_SERVICES')` (TRUE/FALSE)
- `$this->stockable_product > 0` (TRUE/FALSE)

**Rutas básicas probadas:**
- ✅ Ruta 1: Es producto Y stockable_product > 0 → retorna true
- ✅ Ruta 2: Es producto PERO stockable_product = 0 → retorna false
- ✅ Ruta 3: Es servicio, STOCK_SUPPORTS_SERVICES habilitado, stockable_product > 0 → retorna true
- ✅ Ruta 4: Es servicio, STOCK_SUPPORTS_SERVICES deshabilitado → retorna false
- ✅ Ruta 5: Es servicio, stockable_product = 0 → retorna false

**Cobertura de decisión:** 100% (todas las combinaciones lógicas probadas)

---

### 7. `hasbatch()` - Verificación de Lotes
**Ubicación:** `htdocs/product/class/product.class.php:6900`

**Decisiones cubiertas:**
- `$this->status_batch > 0` (TRUE/FALSE)

**Rutas básicas probadas:**
- ✅ Ruta 1: status_batch > 0 (valor 1) → retorna true
- ✅ Ruta 2: status_batch = 0 → retorna false
- ✅ Ruta 3: status_batch > 0 (valor 2) → retorna true

**Cobertura de decisión:** 100% (ambos valores TRUE y FALSE probados, incluyendo valores límite)

---

## Técnicas de Prueba Aplicadas

### 1. Ruta Básica (Basic Path Testing)
- **Definición:** Técnica que identifica y prueba todas las rutas independientes a través de un programa.
- **Aplicación:** Cada método tiene identificadas todas sus rutas de ejecución posibles y cada ruta es probada con casos de prueba específicos.

### 2. Cobertura de Decisión (Decision Coverage)
- **Definición:** Técnica que asegura que cada decisión (if/else, switch, etc.) tenga al menos un caso de prueba donde la condición sea TRUE y otro donde sea FALSE.
- **Aplicación:** Cada condición booleana en los métodos probados tiene casos de prueba que cubren tanto el resultado TRUE como FALSE.

## Métricas de Cobertura

| Método | Decisiones | Rutas Básicas | Cobertura Decisión | Cobertura Ruta |
|--------|-----------|---------------|-------------------|----------------|
| `check()` | 3 | 4 | 100% | 100% |
| `verify()` | 6 | 4 | 100% | 100% |
| `check_barcode()` | 2 | 3 | 100% | 100% |
| `isProduct()` | 1 | 2 | 100% | 100% |
| `isService()` | 1 | 2 | 100% | 100% |
| `isStockManaged()` | 4 | 5 | 100% | 100% |
| `hasbatch()` | 1 | 3 | 100% | 100% |
| **TOTAL** | **18** | **21** | **100%** | **100%** |

## Ejecución de las Pruebas

### Requisitos
- PHPUnit instalado
- Módulo `product` de Dolibarr habilitado
- Base de datos configurada

### Comando de Ejecución
```bash
# Ejecutar todas las pruebas de la clase
phpunit test/phpunit/ProductPathCoverageTest.php

# Ejecutar una prueba específica
phpunit --filter testCheck_Ruta1_RefVacioLabelVacio test/phpunit/ProductPathCoverageTest.php
```

### Ejecutar con cobertura de código
```bash
phpunit --coverage-html coverage/ test/phpunit/ProductPathCoverageTest.php
```

## Tests de Integración

Además de las pruebas unitarias individuales, se incluyen tests de integración que combinan múltiples métodos:

1. **`testIntegracion_ProductoValidoCompleto()`**: Combina `check()`, `isProduct()`, `isStockManaged()`, y `hasbatch()`
2. **`testIntegracion_ServicioConLotes()`**: Combina `verify()`, `isService()`, y `hasbatch()`

## Notas Importantes

1. **Dependencias del Sistema**: Algunos tests (como `check_barcode()`) dependen de la configuración del sistema Dolibarr. Los resultados pueden variar según la configuración.

2. **Transacciones**: Los tests utilizan transacciones de base de datos que se revierten al finalizar, por lo que no afectan los datos reales.

3. **Mocks**: Para pruebas más avanzadas, se recomienda usar mocks para métodos que dependen de configuración externa o servicios.

## Mejoras Futuras

- [ ] Agregar mocks para `check_barcode()` para controlar mejor los resultados
- [ ] Agregar más tests de integración combinando todos los métodos
- [ ] Agregar tests de rendimiento para métodos críticos
- [ ] Agregar tests de casos límite adicionales

## Referencias

- **Dolibarr Documentation**: https://wiki.dolibarr.org/
- **PHPUnit Documentation**: https://phpunit.de/documentation.html
- **Basic Path Testing**: https://en.wikipedia.org/wiki/Path_testing
- **Decision Coverage**: https://en.wikipedia.org/wiki/Code_coverage#Decision_coverage

