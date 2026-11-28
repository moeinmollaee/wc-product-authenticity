<?php
/**
 * Build a Gettext .mo file from translation pairs (no msgfmt required).
 *
 * Usage: php bin/build-mo.php
 *
 * @package WC_Product_Authenticity
 */

$translations = array(
	'WC Product Authenticity' => 'اصالت کالای ووکامرس',
	'Add an authenticity badge (original / non-original) on WooCommerce single product pages.' => 'نمایش برچسب اصالت کالا (اصل / غیراصل) در صفحه تک‌محصول ووکامرس.',
	'WC Product Authenticity requires WooCommerce to be installed and active.' => 'افزونه WC Product Authenticity به ووکامرس نصب‌شده و فعال نیاز دارد.',
	'Original product'     => 'کالای اصل',
	'Non-original product' => 'کالای غیراصل',
	'Product authenticity' => 'اصالت کالا',
	'The authenticity badge is shown on the single product page.' => 'برچسب اصالت در صفحه تک‌محصول نمایش داده می‌شود.',
	'— Select —'           => '— انتخاب کنید —',
);

$headers = "Project-Id-Version: WC Product Authenticity 1.1.0\n"
	. "Language: fa_IR\n"
	. "MIME-Version: 1.0\n"
	. "Content-Type: text/plain; charset=UTF-8\n"
	. "Content-Transfer-Encoding: 8bit\n"
	. "Plural-Forms: nplurals=2; plural=(n > 1);\n";

$entries = array( '' => $headers ) + $translations;

$ids  = '';
$strs = '';
$ids_offsets  = array();
$strs_offsets = array();

foreach ( $entries as $id => $str ) {
	$ids_offsets[]  = array( strlen( $ids ), strlen( $id ) );
	$ids           .= $id . "\0";
	$strs_offsets[] = array( strlen( $strs ), strlen( $str ) );
	$strs          .= $str . "\0";
}

$count       = count( $entries );
$key_start   = 28;
$value_start = $key_start + ( 8 * $count );
$id_start    = $value_start + ( 8 * $count );
$str_start   = $id_start + strlen( $ids );

$mo  = pack( 'Iiiiiii', 0x950412de, 0, $count, $key_start, $value_start, 0, 0 );

foreach ( $ids_offsets as $o ) {
	$mo .= pack( 'ii', $o[1], $id_start + $o[0] );
}

foreach ( $strs_offsets as $o ) {
	$mo .= pack( 'ii', $o[1], $str_start + $o[0] );
}

$mo .= $ids . $strs;

$out = dirname( __DIR__ ) . '/languages/wc-product-authenticity-fa_IR.mo';
file_put_contents( $out, $mo );

echo "Wrote {$out} (" . strlen( $mo ) . " bytes)\n";
