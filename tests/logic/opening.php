<?php

// When an article's excerpt is shown over its text (views/partials/opening.blade.php). It runs the partial's own @php
// block, taken from the file, so it needs PHP and nothing else: php tests/logic/opening.php
// The eval() runs only that code, from this repository, never anything given from outside.
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
preg_match('/@php\n(.*?)@endphp/s', str_replace("\r\n", "\n", (string) file_get_contents(__DIR__.'/../../views/partials/opening.blade.php')), $found);
$cases = [
    ['the first sentence', 'Foxes sleep by day.', '<p>Foxes sleep by day. They hunt at dusk.</p>', true],
    ['words of its own', 'How foxes live.', '<p>Foxes sleep by day.</p>', false],
    ['half a word', 'Can', '<p>Cannot be done.</p>', false],
    ['two paragraphs', 'Foxes sleep. They hunt.', '<p>Foxes sleep.</p><p>They hunt.</p>', true],
    ['cut short', 'Foxes sleep by…', '<p>Foxes sleep by day.</p>', true],
    ['after a captioned picture', 'Foxes sleep by day.', '<figure><img src="x"><figcaption>A fox</figcaption></figure><p>Foxes sleep by day.</p>', true],
    ['quotes and links', 'It’s a “den” & a home', '<p>It’s a <a href="/x">“den”</a> &amp; a home for them.</p>', true],
    ['no excerpt', '', '<p>Foxes.</p>', false],
];
$failed = 0;
foreach ($cases as [$name, $excerpt, $body, $want]) {
    eval($found[1]);
    $good = $doubled === $want;
    $failed += $good ? 0 : 1;
    echo $good ? 'pass ' : 'FAIL ', $name, "\n";
}
exit($failed > 0 ? 1 : 0);
