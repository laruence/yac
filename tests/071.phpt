--TEST--
Lists stored internally as a hash (not packed)
--SKIPIF--
<?php if (!extension_loaded("yac")) print "skip"; ?>
--INI--
yac.enable=1
yac.enable_cli=1
--FILE--
<?php
$yac = new Yac();

function hash_list(array $values) {
	$list = array("x" => 1);
	unset($list["x"]);
	foreach ($values as $value) {
		$list[] = $value;
	}
	return $list;
}

$values = array(
	"strings" => array("one", "two"),
	"scalars" => array(1, true, null, 2.5),
	"mixed"   => array(1, "two", array("three"), 4.0),
	"nested"  => array(hash_list(array("a", "b")), "c"),
);

foreach ($values as $name => $value) {
	$list = hash_list($value);
	echo $name, ": ", $yac->set($name, $list) && $yac->get($name) === $list ? "ok" : "failed", "\n";
}
?>
--EXPECT--
strings: ok
scalars: ok
mixed: ok
nested: ok
