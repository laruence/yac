--TEST--
Arrays and stdClass objects nested up to the serializer depth limit
--SKIPIF--
<?php if (!extension_loaded("yac")) print "skip"; ?>
--INI--
yac.enable=1
yac.enable_cli=1
--FILE--
<?php
$yac = new Yac();

foreach (array(255, 256, 257, 511, 512, 513, 600) as $depth) {
	$array = array();
	$object = new stdClass;
	for ($i = 0; $i < $depth; $i++) {
		$array = array($array);
		$object = (object)array("o" => $object);
	}
	echo $depth, ": ";
	echo $yac->set("array", $array) && $yac->get("array") === $array ? "ok" : "failed", " ";
	echo $yac->set("object", $object) && serialize($yac->get("object")) === serialize($object) ? "ok" : "failed", "\n";
}
?>
--EXPECT--
255: ok ok
256: ok ok
257: ok ok
511: ok ok
512: ok ok
513: ok ok
600: ok ok
