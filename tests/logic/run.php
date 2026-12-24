<?php

// The headline rule on its own: which size a title gets (views/partials/headline.blade.php). It runs the partial's own
// first @php block, taken from the file, so it needs PHP and nothing else: php tests/logic/run.php
// The eval() runs only that code, from this repository, never anything given from outside.
$file = dirname(__DIR__, 2).'/views/partials/headline.blade.php';
preg_match('/@php\n(.*?)@endphp/s', str_replace("\r\n", "\n", (string) @file_get_contents($file)), $m) === 1
    || exit("FAIL headline.blade.php has no @php block\n");
$bad = 0;
foreach (json_decode(file_get_contents(__DIR__.'/titles.json'), true) as [$title, $expected]) {
    $fit = (function (string $title) use ($m): string {
        eval($m[1]);

        return $fit;
    })($title);
    echo $fit === $expected ? 'pass ' : 'FAIL ', $expected, ' ', mb_substr($title, 0, 50), $fit === $expected ? '' : " (got {$fit})", "\n";
    $bad += (int) ($fit !== $expected);
}
exit($bad === 0 ? 0 : 1);
