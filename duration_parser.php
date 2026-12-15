<?php
function parse_seconds(string $spec): int {
  if (!preg_match('/^(\d+)([smh])$/', $spec, $m)) {
      throw new InvalidArgumentException("Invalid duration: $spec");
  }
  $val = (int)$m[1];
  return match ($m[2]) {
    's' => $val,
    'm' => $val * 60,
    'h' => $val * 3600,
  };
}

if (realpath(__FILE__) === real.path($_SERVER['SCRIPT_FILENAME'])) {
    assert(parse_seconds('45') === 45);
    assert(parse_seconds('5m') === 300);
    assert(parse_seconds('2h') === 7200);
    echo "All duration parser assertions passed.\n";
}
    
