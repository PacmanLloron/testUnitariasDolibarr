# Diagramas de Ruta Básica - ProductPathCoverageTest

Este documento muestra los diagramas de flujo de las rutas básicas para cada método probado.

## 1. Método `check()`

```
INICIO
  |
  v
[Sanitizar ref]
  |
  v
[ref vacío?] ---TRUE---> [err++] ---+
  |                                   |
  FALSE                               |
  |                                   |
  v                                   |
[label vacío?] --TRUE--> [err++] ----+
  |                                   |
  FALSE                               |
  |                                   |
  v                                   |
[err > 0?] --TRUE-------------------> [RETURN 0]
  |                                   |
  FALSE                               |
  |                                   |
  v                                   |
[RETURN 1] <--------------------------+
```

**Rutas identificadas:**
- Ruta 1: ref vacío → label vacío → err > 0 → RETURN 0
- Ruta 2: ref válido → label vacío → err > 0 → RETURN 0
- Ruta 3: ref vacío → label válido → err > 0 → RETURN 0
- Ruta 4: ref válido → label válido → err = 0 → RETURN 1

---

## 2. Método `verify()`

```
INICIO
  |
  v
[Inicializar errors = []]
  |
  v
[ref vacío?] --TRUE--> [errors[] = 'ErrorBadRef'] --> [RETURN -2]
  |
  FALSE
  |
  v
[Verificar valores negativos]
  |
  v
[¿Hay valores negativos?] --TRUE--> [errors[] = error] --> [RETURN -4]
  |
  FALSE
  |
  v
[check_barcode()]
  |
  v
[rescode != 0?] --TRUE--> [Verificar tipo de error]
  |                         |
  |                         v
  |                    [rescode == -1?] --TRUE--> [errors[] = 'ErrorBadBarCodeSyntax']
  |                         |
  |                         v
  |                    [rescode == -2?] --TRUE--> [errors[] = 'ErrorBarCodeRequired']
  |                         |
  |                         v
  |                    [rescode == -3?] --TRUE--> [errors[] = 'ErrorBarCodeAlreadyUsed']
  |                         |
  |                         v
  |                    [RETURN -3]
  |
  FALSE
  |
  v
[RETURN 0]
```

**Rutas identificadas:**
- Ruta 1: ref vacío → RETURN -2
- Ruta 2: ref válido → valores negativos → RETURN -4
- Ruta 3: ref válido → valores válidos → barcode error → RETURN -3
- Ruta 4: ref válido → valores válidos → barcode OK → RETURN 0

---

## 3. Método `check_barcode()`

```
INICIO
  |
  v
[isModEnabled('barcode')?] --FALSE--> [RETURN 0]
  |
  TRUE
  |
  v
[getDolGlobalString('BARCODE_PRODUCT_ADDON_NUM')?] --FALSE--> [RETURN 0]
  |
  TRUE
  |
  v
[Cargar módulo barcode]
  |
  v
[Ejecutar verificación del módulo]
  |
  v
[RETURN resultado del módulo]
```

**Rutas identificadas:**
- Ruta 1: módulo deshabilitado → RETURN 0
- Ruta 2: módulo habilitado pero sin configuración → RETURN 0
- Ruta 3: módulo habilitado y configurado → RETURN resultado del módulo

---

## 4. Método `isProduct()`

```
INICIO
  |
  v
[type == TYPE_PRODUCT?] --TRUE--> [RETURN true]
  |
  FALSE
  |
  v
[RETURN false]
```

**Rutas identificadas:**
- Ruta 1: type == TYPE_PRODUCT → RETURN true
- Ruta 2: type != TYPE_PRODUCT → RETURN false

---

## 5. Método `isService()`

```
INICIO
  |
  v
[type == TYPE_SERVICE?] --TRUE--> [RETURN true]
  |
  FALSE
  |
  v
[RETURN false]
```

**Rutas identificadas:**
- Ruta 1: type == TYPE_SERVICE → RETURN true
- Ruta 2: type != TYPE_SERVICE → RETURN false

---

## 6. Método `isStockManaged()`

```
INICIO
  |
  v
[isProduct()?] --TRUE--> [stockable_product > 0?] --TRUE--> [RETURN true]
  |                        |
  |                        FALSE
  |                        |
  |                        v
  |                   [RETURN false]
  |
  FALSE
  |
  v
[isService()?] --FALSE--> [RETURN false]
  |
  TRUE
  |
  v
[STOCK_SUPPORTS_SERVICES?] --FALSE--> [RETURN false]
  |
  TRUE
  |
  v
[stockable_product > 0?] --TRUE--> [RETURN true]
  |
  FALSE
  |
  v
[RETURN false]
```

**Rutas identificadas:**
- Ruta 1: isProduct() = TRUE → stockable_product > 0 = TRUE → RETURN true
- Ruta 2: isProduct() = TRUE → stockable_product > 0 = FALSE → RETURN false
- Ruta 3: isProduct() = FALSE → isService() = TRUE → STOCK_SUPPORTS_SERVICES = TRUE → stockable_product > 0 = TRUE → RETURN true
- Ruta 4: isProduct() = FALSE → isService() = TRUE → STOCK_SUPPORTS_SERVICES = FALSE → RETURN false
- Ruta 5: isProduct() = FALSE → isService() = TRUE → STOCK_SUPPORTS_SERVICES = TRUE → stockable_product > 0 = FALSE → RETURN false

---

## 7. Método `hasbatch()`

```
INICIO
  |
  v
[status_batch > 0?] --TRUE--> [RETURN true]
  |
  FALSE
  |
  v
[RETURN false]
```

**Rutas identificadas:**
- Ruta 1: status_batch > 0 (valor 1) → RETURN true
- Ruta 2: status_batch = 0 → RETURN false
- Ruta 3: status_batch > 0 (valor 2) → RETURN true

---

## Complejidad Ciclomática

La **complejidad ciclomática** (V(G)) se calcula como:
```
V(G) = E - N + 2P
```
Donde:
- E = número de aristas (edges)
- N = número de nodos (nodes)
- P = número de componentes conectados

| Método | Decisiones | Complejidad Ciclomática | Rutas Básicas |
|--------|-----------|------------------------|---------------|
| `check()` | 3 | 4 | 4 |
| `verify()` | 6 | 7 | 4 |
| `check_barcode()` | 2 | 3 | 3 |
| `isProduct()` | 1 | 2 | 2 |
| `isService()` | 1 | 2 | 2 |
| `isStockManaged()` | 4 | 5 | 5 |
| `hasbatch()` | 1 | 2 | 3 |

**Total de rutas básicas:** 23 rutas identificadas y probadas

---

## Matriz de Cobertura de Decisión

| Método | Condición | TRUE Probado | FALSE Probado | Cobertura |
|--------|-----------|--------------|---------------|-----------|
| `check()` | `ref vacío` | ✅ | ✅ | 100% |
| `check()` | `label vacío` | ✅ | ✅ | 100% |
| `check()` | `err > 0` | ✅ | ✅ | 100% |
| `verify()` | `!ref` | ✅ | ✅ | 100% |
| `verify()` | `valores < 0` | ✅ | ✅ | 100% |
| `verify()` | `rescode != 0` | ✅ | ✅ | 100% |
| `check_barcode()` | `isModEnabled('barcode')` | ✅ | ✅ | 100% |
| `check_barcode()` | `getDolGlobalString(...)` | ✅ | ✅ | 100% |
| `isProduct()` | `type == TYPE_PRODUCT` | ✅ | ✅ | 100% |
| `isService()` | `type == TYPE_SERVICE` | ✅ | ✅ | 100% |
| `isStockManaged()` | `isProduct()` | ✅ | ✅ | 100% |
| `isStockManaged()` | `isService()` | ✅ | ✅ | 100% |
| `isStockManaged()` | `STOCK_SUPPORTS_SERVICES` | ✅ | ✅ | 100% |
| `isStockManaged()` | `stockable_product > 0` | ✅ | ✅ | 100% |
| `hasbatch()` | `status_batch > 0` | ✅ | ✅ | 100% |

**Cobertura total de decisión:** 100% (15/15 condiciones)

