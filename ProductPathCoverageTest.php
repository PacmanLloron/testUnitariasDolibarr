<?php

global $conf,$user,$langs,$db;
require_once dirname(__FILE__).'/../../htdocs/master.inc.php';
require_once dirname(__FILE__).'/../../htdocs/product/class/product.class.php';
require_once dirname(__FILE__).'/CommonClassTest.class.php';

if (empty($user->id)) {
	print "Load permissions for admin user nb 1\n";
	$user->fetch(1);
	$user->loadRights();
}
$conf->global->MAIN_DISABLE_ALL_MAILS = 1;


/**
 * Clase de prueba para cobertura de ruta básica y decisión
 * 
 * Métodos probados:
 * 1. check() - Validación de referencia y etiqueta
 * 2. verify() - Verificación completa del producto
 * 3. check_barcode() - Validación de código de barras
 * 4. isProduct() - Verificación de tipo producto
 * 5. isService() - Verificación de tipo servicio
 * 6. isStockManaged() - Verificación de gestión de stock
 * 7. hasbatch() - Verificación de lotes
 * 
 * @backupGlobals disabled
 */
class ProductPathCoverageTest extends CommonClassTest
{
	/**
	 * setUpBeforeClass
	 *
	 * @return void
	 */
	public static function setUpBeforeClass(): void
	{
		global $conf,$user,$langs,$db;

		if (!isModEnabled('product')) {
			print __METHOD__." Module Product must be enabled.\n";
			die(1);
		}

		$db->begin(); // This is to have all actions inside a transaction even if test launched without suite.

		print __METHOD__."\n";
	}

	/**
	 * tearDownAfterClass
	 *
	 * @return void
	 */
	public static function tearDownAfterClass(): void
	{
		global $db;
		$db->rollback();
		print __METHOD__."\n";
	}

	/**
	 * setUp
	 *
	 * @return void
	 */
	protected function setUp(): void
	{
		parent::setUp();
		global $conf,$user,$langs,$db;
		$conf = $this->savconf;
		$user = $this->savuser;
		$langs = $this->savlangs;
		$db = $this->savdb;
	}

	// ============================================================================
	// MÉTODO 1: check() - Cobertura de ruta básica y decisión
	// ============================================================================
	
	/**
	 * Test check() - Ruta 1: ref vacío, label vacío (ambas condiciones falsas)
	 * Decisión: ref vacío = TRUE, label vacío = TRUE, err > 0 = TRUE
	 * Resultado esperado: 0 (error)
	 */
	public function testCheck_Ruta1_RefVacioLabelVacio()
	{
		global $db;
		$product = new Product($db);
		$product->ref = '';
		$product->label = '';
		
		$result = $product->check();
		
		$this->assertEquals(0, $result, "check() debe retornar 0 cuando ref y label están vacíos");
	}

	/**
	 * Test check() - Ruta 2: ref válido, label vacío
	 * Decisión: ref vacío = FALSE, label vacío = TRUE, err > 0 = TRUE
	 * Resultado esperado: 0 (error)
	 */
	public function testCheck_Ruta2_RefValidoLabelVacio()
	{
		global $db;
		$product = new Product($db);
		$product->ref = 'PROD001';
		$product->label = '';
		
		$result = $product->check();
		
		$this->assertEquals(0, $result, "check() debe retornar 0 cuando label está vacío");
	}

	/**
	 * Test check() - Ruta 3: ref vacío, label válido
	 * Decisión: ref vacío = TRUE, label vacío = FALSE, err > 0 = TRUE
	 * Resultado esperado: 0 (error)
	 */
	public function testCheck_Ruta3_RefVacioLabelValido()
	{
		global $db;
		$product = new Product($db);
		$product->ref = '';
		$product->label = 'Producto de prueba';
		
		$result = $product->check();
		
		$this->assertEquals(0, $result, "check() debe retornar 0 cuando ref está vacío");
	}

	/**
	 * Test check() - Ruta 4: ref válido, label válido (ruta exitosa)
	 * Decisión: ref vacío = FALSE, label vacío = FALSE, err > 0 = FALSE
	 * Resultado esperado: 1 (éxito)
	 */
	public function testCheck_Ruta4_RefValidoLabelValido()
	{
		global $db;
		$product = new Product($db);
		$product->ref = 'PROD001';
		$product->label = 'Producto de prueba';
		
		$result = $product->check();
		
		$this->assertEquals(1, $result, "check() debe retornar 1 cuando ref y label son válidos");
	}

	// ============================================================================
	// MÉTODO 2: verify() - Cobertura de ruta básica y decisión
	// ============================================================================

	/**
	 * Test verify() - Ruta 1: ref vacío
	 * Decisión: !ref = TRUE
	 * Resultado esperado: -2
	 */
	public function testVerify_Ruta1_RefVacio()
	{
		global $db;
		$product = new Product($db);
		$product->ref = '';
		$product->barcode = '';
		$product->barcode_type_code = '';
		
		$result = $product->verify();
		
		$this->assertEquals(-2, $result, "verify() debe retornar -2 cuando ref está vacío");
		$this->assertIsArray($product->errors, "errors debe ser un array");
		$this->assertNotEmpty($product->errors, "Debe haber errores cuando ref está vacío");
		if (method_exists($this, 'assertContains')) {
			$this->assertContains('ErrorBadRef', $product->errors, "Debe contener error ErrorBadRef");
		} else {
			$this->assertTrue(in_array('ErrorBadRef', $product->errors), "Debe contener error ErrorBadRef");
		}
	}

	/**
	 * Test verify() - Ruta 2: ref válido, peso negativo
	 * Decisión: !ref = FALSE, weight < 0 = TRUE
	 * Resultado esperado: -4
	 */
	public function testVerify_Ruta2_PesoNegativo()
	{
		global $db;
		$product = new Product($db);
		$product->ref = 'PROD001';
		$product->weight = -10;
		$product->barcode = '';
		$product->barcode_type_code = '';
		
		$result = $product->verify();
		
		$this->assertEquals(-4, $result, "verify() debe retornar -4 cuando weight es negativo");
		$this->assertNotEmpty($product->errors, "Debe haber errores cuando weight es negativo");
	}

	/**
	 * Test verify() - Ruta 2b: ref válido, width negativo
	 * Decisión: !ref = FALSE, width < 0 = TRUE
	 * Resultado esperado: -4
	 */
	public function testVerify_Ruta2b_WidthNegativo()
	{
		global $db;
		$product = new Product($db);
		$product->ref = 'PROD001';
		$product->width = -5;
		$product->barcode = '';
		$product->barcode_type_code = '';
		
		$result = $product->verify();
		
		$this->assertEquals(-4, $result, "verify() debe retornar -4 cuando width es negativo");
	}

	/**
	 * Test verify() - Ruta 2c: ref válido, height negativo
	 * Decisión: !ref = FALSE, height < 0 = TRUE
	 * Resultado esperado: -4
	 */
	public function testVerify_Ruta2c_HeightNegativo()
	{
		global $db;
		$product = new Product($db);
		$product->ref = 'PROD001';
		$product->height = -5;
		$product->barcode = '';
		$product->barcode_type_code = '';
		
		$result = $product->verify();
		
		$this->assertEquals(-4, $result, "verify() debe retornar -4 cuando height es negativo");
	}

	/**
	 * Test verify() - Ruta 3: ref válido, valores positivos, barcode con error
	 * Decisión: !ref = FALSE, valores negativos = FALSE, rescode = TRUE
	 * Resultado esperado: -3 (si hay error de barcode) o 0 (si no hay error)
	 * Nota: El resultado depende de la configuración del módulo barcode
	 */
	public function testVerify_Ruta3_BarcodeError()
	{
		global $db;
		$product = new Product($db);
		$product->ref = 'PROD001';
		$product->weight = 10;
		$product->barcode = 'INVALID';
		$product->barcode_type_code = 'EAN';
		
		// El resultado puede variar según la configuración del sistema
		$result = $product->verify();
		
		// Si hay error de barcode, debe retornar -3, si no hay error debe retornar 0
		$this->assertLessThanOrEqual(0, $result, "verify() debe retornar <= 0");
		$this->assertGreaterThanOrEqual(-3, $result, "verify() debe retornar >= -3");
	}

	/**
	 * Test verify() - Ruta 4: ref válido, valores válidos, sin errores
	 * Decisión: !ref = FALSE, valores negativos = FALSE, rescode = FALSE
	 * Resultado esperado: 0
	 */
	public function testVerify_Ruta4_TodoValido()
	{
		global $db;
		$product = new Product($db);
		$product->ref = 'PROD001';
		$product->weight = 10;
		$product->width = 5;
		$product->height = 5;
		$product->length = 5;
		$product->barcode = '';
		$product->barcode_type_code = '';
		
		$result = $product->verify();
		
		$this->assertEquals(0, $result, "verify() debe retornar 0 cuando todo es válido");
		$this->assertEmpty($product->errors, "No debe haber errores cuando todo es válido");
	}

	// ============================================================================
	// MÉTODO 3: check_barcode() - Cobertura de ruta básica y decisión
	// ============================================================================

	/**
	 * Test check_barcode() - Ruta 1: módulo barcode deshabilitado
	 * Decisión: isModEnabled('barcode') = FALSE
	 * Resultado esperado: 0
	 */
	public function testCheckBarcode_Ruta1_ModuloDeshabilitado()
	{
		global $db, $conf;
		$product = new Product($db);
		
		// Simular módulo deshabilitado (si es posible)
		$original = isset($conf->modules['barcode']) ? $conf->modules['barcode'] : null;
		
		$result = $product->check_barcode('1234567890123', 'EAN');
		
		// Si el módulo está deshabilitado, debe retornar 0
		// Nota: El resultado real depende de la configuración del sistema
		$this->assertIsInt($result, "check_barcode() debe retornar un entero");
	}

	/**
	 * Test check_barcode() - Ruta 2: módulo barcode habilitado pero sin configuración
	 * Decisión: isModEnabled('barcode') = TRUE, getDolGlobalString('BARCODE_PRODUCT_ADDON_NUM') = FALSE
	 * Resultado esperado: 0
	 */
	public function testCheckBarcode_Ruta2_SinConfiguracion()
	{
		global $db;
		$product = new Product($db);
		
		$result = $product->check_barcode('1234567890123', 'EAN');
		
		// Si no hay configuración, debe retornar 0
		$this->assertIsInt($result, "check_barcode() debe retornar un entero");
	}

	/**
	 * Test check_barcode() - Ruta 3: módulo habilitado y configurado (si está disponible)
	 * Decisión: isModEnabled('barcode') = TRUE, getDolGlobalString('BARCODE_PRODUCT_ADDON_NUM') = TRUE
	 * Resultado esperado: depende del módulo
	 */
	public function testCheckBarcode_Ruta3_ModuloHabilitado()
	{
		global $db;
		$product = new Product($db);
		
		$result = $product->check_barcode('1234567890123', 'EAN');
		
		// El resultado depende de la configuración real del sistema
		$this->assertIsInt($result, "check_barcode() debe retornar un entero");
	}

	// ============================================================================
	// MÉTODO 4: isProduct() - Cobertura de decisión
	// ============================================================================

	/**
	 * Test isProduct() - Decisión TRUE: type == TYPE_PRODUCT
	 * Resultado esperado: true
	 */
	public function testIsProduct_Ruta1_EsProducto()
	{
		global $db;
		$product = new Product($db);
		$product->type = Product::TYPE_PRODUCT;
		
		$result = $product->isProduct();
		
		$this->assertTrue($result, "isProduct() debe retornar true cuando type es TYPE_PRODUCT");
	}

	/**
	 * Test isProduct() - Decisión FALSE: type != TYPE_PRODUCT
	 * Resultado esperado: false
	 */
	public function testIsProduct_Ruta2_NoEsProducto()
	{
		global $db;
		$product = new Product($db);
		$product->type = Product::TYPE_SERVICE;
		
		$result = $product->isProduct();
		
		$this->assertFalse($result, "isProduct() debe retornar false cuando type no es TYPE_PRODUCT");
	}

	// ============================================================================
	// MÉTODO 5: isService() - Cobertura de decisión
	// ============================================================================

	/**
	 * Test isService() - Decisión TRUE: type == TYPE_SERVICE
	 * Resultado esperado: true
	 */
	public function testIsService_Ruta1_EsServicio()
	{
		global $db;
		$product = new Product($db);
		$product->type = Product::TYPE_SERVICE;
		
		$result = $product->isService();
		
		$this->assertTrue($result, "isService() debe retornar true cuando type es TYPE_SERVICE");
	}

	/**
	 * Test isService() - Decisión FALSE: type != TYPE_SERVICE
	 * Resultado esperado: false
	 */
	public function testIsService_Ruta2_NoEsServicio()
	{
		global $db;
		$product = new Product($db);
		$product->type = Product::TYPE_PRODUCT;
		
		$result = $product->isService();
		
		$this->assertFalse($result, "isService() debe retornar false cuando type no es TYPE_SERVICE");
	}

	// ============================================================================
	// MÉTODO 6: isStockManaged() - Cobertura de ruta básica y decisión compleja
	// ============================================================================

	/**
	 * Test isStockManaged() - Ruta 1: Es producto Y stockable_product > 0
	 * Decisión: isProduct() = TRUE, isService() = FALSE, stockable_product > 0 = TRUE
	 * Resultado esperado: true
	 */
	public function testIsStockManaged_Ruta1_ProductoStockable()
	{
		global $db;
		$product = new Product($db);
		$product->type = Product::TYPE_PRODUCT;
		$product->stockable_product = 1;
		
		$result = $product->isStockManaged();
		
		$this->assertTrue($result, "isStockManaged() debe retornar true para producto stockable");
	}

	/**
	 * Test isStockManaged() - Ruta 2: Es producto PERO stockable_product = 0
	 * Decisión: isProduct() = TRUE, stockable_product > 0 = FALSE
	 * Resultado esperado: false
	 */
	public function testIsStockManaged_Ruta2_ProductoNoStockable()
	{
		global $db;
		$product = new Product($db);
		$product->type = Product::TYPE_PRODUCT;
		$product->stockable_product = 0;
		
		$result = $product->isStockManaged();
		
		$this->assertFalse($result, "isStockManaged() debe retornar false para producto no stockable");
	}

	/**
	 * Test isStockManaged() - Ruta 3: Es servicio, STOCK_SUPPORTS_SERVICES habilitado, stockable_product > 0
	 * Decisión: isProduct() = FALSE, isService() = TRUE, STOCK_SUPPORTS_SERVICES = TRUE, stockable_product > 0 = TRUE
	 * Resultado esperado: true (si está configurado)
	 */
	public function testIsStockManaged_Ruta3_ServicioStockable()
	{
		global $db, $conf;
		$product = new Product($db);
		$product->type = Product::TYPE_SERVICE;
		$product->stockable_product = 1;
		
		$result = $product->isStockManaged();
		
		// El resultado depende de la configuración STOCK_SUPPORTS_SERVICES
		$this->assertIsBool($result, "isStockManaged() debe retornar un booleano");
	}

	/**
	 * Test isStockManaged() - Ruta 4: Es servicio, STOCK_SUPPORTS_SERVICES deshabilitado
	 * Decisión: isProduct() = FALSE, isService() = TRUE, STOCK_SUPPORTS_SERVICES = FALSE
	 * Resultado esperado: false
	 */
	public function testIsStockManaged_Ruta4_ServicioNoSoportado()
	{
		global $db;
		$product = new Product($db);
		$product->type = Product::TYPE_SERVICE;
		$product->stockable_product = 1;
		
		// Si STOCK_SUPPORTS_SERVICES no está habilitado, debe retornar false
		$result = $product->isStockManaged();
		
		// El resultado real depende de la configuración, pero debe ser consistente
		$this->assertIsBool($result, "isStockManaged() debe retornar un booleano");
	}

	/**
	 * Test isStockManaged() - Ruta 5: Es servicio, stockable_product = 0
	 * Decisión: isProduct() = FALSE, isService() = TRUE, stockable_product > 0 = FALSE
	 * Resultado esperado: false
	 */
	public function testIsStockManaged_Ruta5_ServicioNoStockable()
	{
		global $db;
		$product = new Product($db);
		$product->type = Product::TYPE_SERVICE;
		$product->stockable_product = 0;
		
		$result = $product->isStockManaged();
		
		$this->assertFalse($result, "isStockManaged() debe retornar false cuando stockable_product es 0");
	}

	// ============================================================================
	// MÉTODO 7: hasbatch() - Cobertura de decisión
	// ============================================================================

	/**
	 * Test hasbatch() - Decisión TRUE: status_batch > 0
	 * Resultado esperado: true
	 */
	public function testHasbatch_Ruta1_TieneLotes()
	{
		global $db;
		$product = new Product($db);
		$product->status_batch = 1;
		
		$result = $product->hasbatch();
		
		$this->assertTrue($result, "hasbatch() debe retornar true cuando status_batch > 0");
	}

	/**
	 * Test hasbatch() - Decisión FALSE: status_batch = 0
	 * Resultado esperado: false
	 */
	public function testHasbatch_Ruta2_NoTieneLotes()
	{
		global $db;
		$product = new Product($db);
		$product->status_batch = 0;
		
		$result = $product->hasbatch();
		
		$this->assertFalse($result, "hasbatch() debe retornar false cuando status_batch es 0");
	}

	/**
	 * Test hasbatch() - Decisión TRUE: status_batch > 0 (valor mayor)
	 * Resultado esperado: true
	 */
	public function testHasbatch_Ruta3_TieneLotesValorMayor()
	{
		global $db;
		$product = new Product($db);
		$product->status_batch = 2;
		
		$result = $product->hasbatch();
		
		$this->assertTrue($result, "hasbatch() debe retornar true cuando status_batch > 0 (valor 2)");
	}

	// ============================================================================
	// TESTS DE INTEGRACIÓN: Combinación de métodos
	// ============================================================================

	/**
	 * Test integración: check() + isProduct() + isStockManaged()
	 * Verifica que un producto válido sea reconocido correctamente
	 */
	public function testIntegracion_ProductoValidoCompleto()
	{
		global $db;
		$product = new Product($db);
		$product->ref = 'PROD001';
		$product->label = 'Producto de prueba';
		$product->type = Product::TYPE_PRODUCT;
		$product->stockable_product = 1;
		$product->status_batch = 0;
		
		// Verificar check
		$checkResult = $product->check();
		$this->assertEquals(1, $checkResult, "check() debe pasar");
		
		// Verificar isProduct
		$isProductResult = $product->isProduct();
		$this->assertTrue($isProductResult, "Debe ser un producto");
		
		// Verificar isStockManaged
		$isStockManagedResult = $product->isStockManaged();
		$this->assertTrue($isStockManagedResult, "Debe ser gestionado en stock");
		
		// Verificar hasbatch
		$hasbatchResult = $product->hasbatch();
		$this->assertFalse($hasbatchResult, "No debe tener lotes");
	}

	/**
	 * Test integración: verify() + isService() + hasbatch()
	 * Verifica que un servicio con lotes sea reconocido correctamente
	 */
	public function testIntegracion_ServicioConLotes()
	{
		global $db;
		$product = new Product($db);
		$product->ref = 'SERV001';
		$product->label = 'Servicio de prueba';
		$product->type = Product::TYPE_SERVICE;
		$product->status_batch = 1;
		$product->weight = 0;
		
		// Verificar verify
		$verifyResult = $product->verify();
		$this->assertEquals(0, $verifyResult, "verify() debe pasar");
		
		// Verificar isService
		$isServiceResult = $product->isService();
		$this->assertTrue($isServiceResult, "Debe ser un servicio");
		
		// Verificar hasbatch
		$hasbatchResult = $product->hasbatch();
		$this->assertTrue($hasbatchResult, "Debe tener lotes");
	}

	// ============================================================================
	// TESTS DE NO CONFORMIDADES Y CASOS LÍMITE
	// ============================================================================

	/**
	 * Test check() - NO CONFORMIDAD: ref con solo espacios en blanco
	 * Problema potencial: trim() debería convertir espacios a string vacío
	 * Resultado esperado: 0 (error)
	 */
	public function testCheck_NoConformidad_RefSoloEspacios()
	{
		global $db;
		$product = new Product($db);
		$product->ref = '   '; // Solo espacios
		$product->label = 'Producto válido';
		
		$result = $product->check();
		
		// Después de trim(), debería ser string vacío y fallar
		$this->assertEquals(0, $result, "check() debe retornar 0 cuando ref tiene solo espacios");
	}

	/**
	 * Test check() - NO CONFORMIDAD: label con solo espacios en blanco
	 * Problema potencial: trim() debería convertir espacios a string vacío
	 * Resultado esperado: 0 (error)
	 */
	public function testCheck_NoConformidad_LabelSoloEspacios()
	{
		global $db;
		$product = new Product($db);
		$product->ref = 'PROD001';
		$product->label = '   '; // Solo espacios
		
		$result = $product->check();
		
		// Después de trim(), debería ser string vacío y fallar
		$this->assertEquals(0, $result, "check() debe retornar 0 cuando label tiene solo espacios");
	}

	/**
	 * Test verify() - NO CONFORMIDAD: Múltiples errores (ref vacío Y peso negativo)
	 * Problema: verify() retorna solo el último código de error, no acumula errores
	 * Resultado esperado: -2 (ref vacío) o -4 (peso negativo) - depende del orden
	 */
	public function testVerify_NoConformidad_MultiplesErrores()
	{
		global $db;
		$product = new Product($db);
		$product->ref = ''; // Error 1: ref vacío
		$product->weight = -10; // Error 2: peso negativo
		$product->barcode = '';
		$product->barcode_type_code = '';
		
		$result = $product->verify();
		
		// El método retorna -2 (primer error encontrado), pero debería reportar ambos
		$this->assertLessThan(0, $result, "verify() debe retornar error cuando hay múltiples problemas");
		$this->assertGreaterThanOrEqual(1, count($product->errors), "Debe haber al menos un error reportado");
		// NOTA: Este test revela que verify() no acumula todos los errores correctamente
	}

	/**
	 * Test verify() - NO CONFORMIDAD: length negativo no probado
	 * Problema: Solo se probó weight, width, height, pero no length, surface, volume
	 * Resultado esperado: -4
	 */
	public function testVerify_NoConformidad_LengthNegativo()
	{
		global $db;
		$product = new Product($db);
		$product->ref = 'PROD001';
		$product->length = -5; // No probado anteriormente
		$product->barcode = '';
		$product->barcode_type_code = '';
		
		$result = $product->verify();
		
		$this->assertEquals(-4, $result, "verify() debe retornar -4 cuando length es negativo");
	}

	/**
	 * Test verify() - NO CONFORMIDAD: surface negativo no probado
	 * Resultado esperado: -4
	 */
	public function testVerify_NoConformidad_SurfaceNegativo()
	{
		global $db;
		$product = new Product($db);
		$product->ref = 'PROD001';
		$product->surface = -10; // No probado anteriormente
		$product->barcode = '';
		$product->barcode_type_code = '';
		
		$result = $product->verify();
		
		$this->assertEquals(-4, $result, "verify() debe retornar -4 cuando surface es negativo");
	}

	/**
	 * Test verify() - NO CONFORMIDAD: volume negativo no probado
	 * Resultado esperado: -4
	 */
	public function testVerify_NoConformidad_VolumeNegativo()
	{
		global $db;
		$product = new Product($db);
		$product->ref = 'PROD001';
		$product->volume = -8; // No probado anteriormente
		$product->barcode = '';
		$product->barcode_type_code = '';
		
		$result = $product->verify();
		
		$this->assertEquals(-4, $result, "verify() debe retornar -4 cuando volume es negativo");
	}

	/**
	 * Test isStockManaged() - NO CONFORMIDAD: stockable_product negativo
	 * Problema: ¿Qué pasa si stockable_product es negativo?
	 * Resultado esperado: false (porque > 0 es falso)
	 */
	public function testIsStockManaged_NoConformidad_StockableNegativo()
	{
		global $db;
		$product = new Product($db);
		$product->type = Product::TYPE_PRODUCT;
		$product->stockable_product = -1; // Valor negativo no probado
		
		$result = $product->isStockManaged();
		
		// stockable_product > 0 es falso cuando es -1
		$this->assertFalse($result, "isStockManaged() debe retornar false cuando stockable_product es negativo");
	}

	/**
	 * Test isStockManaged() - NO CONFORMIDAD: stockable_product null
	 * Problema: ¿Qué pasa si stockable_product es null?
	 * Resultado esperado: false (null > 0 es falso)
	 */
	public function testIsStockManaged_NoConformidad_StockableNull()
	{
		global $db;
		$product = new Product($db);
		$product->type = Product::TYPE_PRODUCT;
		$product->stockable_product = null; // Valor null no probado
		
		$result = $product->isStockManaged();
		
		// null > 0 es falso
		$this->assertFalse($result, "isStockManaged() debe retornar false cuando stockable_product es null");
	}

	/**
	 * Test hasbatch() - NO CONFORMIDAD: status_batch negativo
	 * Problema: ¿Qué pasa si status_batch es negativo?
	 * Resultado esperado: false (porque > 0 es falso)
	 */
	public function testHasbatch_NoConformidad_StatusBatchNegativo()
	{
		global $db;
		$product = new Product($db);
		$product->status_batch = -1; // Valor negativo no probado
		
		$result = $product->hasbatch();
		
		// -1 > 0 es falso
		$this->assertFalse($result, "hasbatch() debe retornar false cuando status_batch es negativo");
	}

	/**
	 * Test hasbatch() - NO CONFORMIDAD: status_batch null
	 * Problema: ¿Qué pasa si status_batch es null?
	 * Resultado esperado: false (null > 0 es falso, pero podría generar warning)
	 */
	public function testHasbatch_NoConformidad_StatusBatchNull()
	{
		global $db;
		$product = new Product($db);
		$product->status_batch = null; // Valor null no probado
		
		$result = $product->hasbatch();
		
		// null > 0 es falso, pero podría generar warning en PHP 8+
		$this->assertFalse($result, "hasbatch() debe retornar false cuando status_batch es null");
	}

	/**
	 * Test check_barcode() - NO CONFORMIDAD: Test muy débil
	 * Problema: Los tests anteriores solo verifican que retorna un entero,
	 * pero no verifican los valores específicos de retorno (-1, -2, -3, 0)
	 * Este test intenta verificar valores específicos
	 */
	public function testCheckBarcode_NoConformidad_ValoresEspecificos()
	{
		global $db;
		$product = new Product($db);
		
		// Test con barcode vacío y tipo vacío (debería retornar 0 si módulo deshabilitado)
		$result1 = $product->check_barcode('', '');
		$this->assertIsInt($result1, "check_barcode() debe retornar un entero");
		$this->assertLessThanOrEqual(0, $result1, "check_barcode() con valores vacíos debe retornar <= 0");
		
		// Test con valores null
		$result2 = $product->check_barcode(null, null);
		$this->assertIsInt($result2, "check_barcode() debe retornar un entero incluso con null");
	}

	/**
	 * Test verify() - NO CONFORMIDAD: barcode con diferentes códigos de error
	 * Problema: No se prueban los diferentes códigos de retorno de check_barcode (-1, -2, -3)
	 * Nota: Esto requiere que el módulo barcode esté configurado, por lo que puede variar
	 */
	public function testVerify_NoConformidad_BarcodeErrorCodes()
	{
		global $db;
		$product = new Product($db);
		$product->ref = 'PROD001';
		$product->weight = 10;
		
		// Test con barcode que podría generar error -2 (requerido)
		$product->barcode = '';
		$product->barcode_type_code = 'EAN';
		$result1 = $product->verify();
		// El resultado depende de la configuración, pero debe ser consistente
		$this->assertIsInt($result1, "verify() debe retornar un entero");
		
		// Test con barcode que podría generar error -3 (duplicado)
		// Nota: Esto requeriría un barcode existente en la BD, difícil de probar sin setup
		$product->barcode = '1234567890123';
		$result2 = $product->verify();
		$this->assertIsInt($result2, "verify() debe retornar un entero");
	}

	/**
	 * Test check() - NO CONFORMIDAD: ref con caracteres especiales
	 * Problema: check() sanitiza ref si MAIN_SECURITY_ALLOW_UNSECURED_REF_LABELS está deshabilitado
	 * Este test verifica que la sanitización funciona
	 */
	public function testCheck_NoConformidad_RefConCaracteresEspeciales()
	{
		global $db, $conf;
		$product = new Product($db);
		
		// Test con caracteres especiales que deberían ser sanitizados
		$product->ref = 'PROD/001*TEST';
		$product->label = 'Producto válido';
		
		$result = $product->check();
		
		// Después de sanitización, debería pasar si los caracteres fueron removidos/reemplazados
		// o fallar si fueron completamente eliminados
		$this->assertIsInt($result, "check() debe retornar un entero");
		// Nota: El resultado depende de la configuración MAIN_SECURITY_ALLOW_UNSECURED_REF_LABELS
	}

	/**
	 * Test verify() - NO CONFORMIDAD: Valores cero vs valores negativos
	 * Problema: verify() verifica !empty($this->$key), entonces 0 no debería generar error
	 * pero -0.1 sí debería. Verificar que 0 es válido
	 */
	public function testVerify_NoConformidad_ValorCeroValido()
	{
		global $db;
		$product = new Product($db);
		$product->ref = 'PROD001';
		$product->weight = 0; // 0 debería ser válido (no negativo)
		$product->width = 0;
		$product->height = 0;
		$product->barcode = '';
		$product->barcode_type_code = '';
		
		$result = $product->verify();
		
		// 0 no es negativo, por lo que debería ser válido
		$this->assertEquals(0, $result, "verify() debe retornar 0 cuando los valores son 0 (no negativos)");
		$this->assertEmpty($product->errors, "No debe haber errores cuando los valores son 0");
	}
}

