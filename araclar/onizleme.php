<?php
// Laravel vendor olmadan Blade şablonlarını statik HTML önizlemeye çeviren küçük araç.
// Kullanım: php onizleme.php <proje> <cikti>
[$_, $PROJE, $CIKTI] = $argv;
$CFG = [];
foreach (['firma', 'branslar', 'gorseller', 'instagram', 'ikonlar', 'slider', 'sss', 'yorumlar', 'sirketler', 'oyun', 'rehber'] as $c) {
    $CFG[$c] = (function ($f) { $env = fn ($k, $d = null) => $d; return eval('?>'.str_replace('env(', '$env(', file_get_contents($f))); })("$PROJE/config/$c.php");
}
$GLOBALS['CFG'] = $CFG; $GLOBALS['PROJE'] = $PROJE; $GLOBALS['SAYFA'] = '';

function config($k, $d = null) { $v = $GLOBALS['CFG']; foreach (explode('.', $k) as $p) { if (!is_array($v) || !array_key_exists($p, $v)) return $d; $v = $v[$p]; } return $v; }
function e($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }
function asset($p) { return $p; }
function public_path($p) { return $GLOBALS['PROJE'].'/public/'.$p; }
function url($p = null) { return $p === null ? new class { function current() { return 'https://karamandegisimsigorta.com/'; } } : $p; }
function old($k, $d = null) { return $d; }
function session($k) { return null; }
function route($n, $p = null) {
    $m = ['anasayfa' => 'index.html', 'sigortalar' => 'sigortalar.html', 'hakkimizda' => 'hakkimizda.html', 'iletisim' => 'iletisim.html', 'kvkk' => 'kvkk.html', 'hasar' => 'hasar-destek.html', 'sss' => 'sss.html', 'kampanya' => 'kampanya.html', 'teklif' => '#', 'brans' => "sigorta-$p.html"];
    return $m[$n];
}
function request($k = null, $d = null) { if ($k !== null) return $d; return new class { function routeIs(...$a) { return in_array($GLOBALS['ROTA'], $a); } }; }
if (getenv('DOCS')) { function gorsel($a, $w = 1600) { return "img/$a.jpg"; } }
require $GLOBALS['PROJE'].'/app/helpers.php';

function derle($s) {
    $s = preg_replace('/\{\{--.*?--\}\}/s', '', $s);
    $s = preg_replace_callback('/@php\((.*?)\)\n/', fn ($m) => "<?php {$m[1]}; ?>\n", $s);
    $s = preg_replace('/\{!!\s*(.+?)\s*!!\}/s', '<?php echo $1; ?>', $s);
    $s = preg_replace('/\{\{\s*(.+?)\s*\}\}/s', '<?php echo e($1); ?>', $s);
    $par = '(\((?:[^()]|(?2))*\))';
    $s = preg_replace_callback("/@(extends|section|yield|include|foreach|for|if|elseif|isset|checked|selected|json|error|push|stack)\s*$par/", function ($m) {
        [$_, $d, $a] = $m; $i = substr($a, 1, -1);
        switch ($d) {
            case 'extends': return "<?php [\$__ext] = [$i]; ?>";
            case 'section': return str_contains($i, ',') ? "<?php \$GLOBALS['BOL'][".strtok($i, ',')."] = e(".substr($i, strpos($i, ',') + 1)."); ?>" : "<?php \$__bol[] = $i; ob_start(); ?>";
            case 'yield': return "<?php echo \$GLOBALS['BOL'][".strtok($i, ',')."] ?? ".(str_contains($i, ',') ? 'e('.substr($i, strpos($i, ',') + 1).')' : "''")."; ?>";
            case 'include': return str_contains($i, ',') ? "<?php echo goster(".strtok($i, ',').", ".substr($i, strpos($i, ',') + 1)." + get_defined_vars()); ?>" : "<?php echo goster($i, get_defined_vars()); ?>";
            case 'foreach': return "<?php \$__ls[] = \$loop ?? null; \$__ns[] = \$__n ?? 0; \$__n = 0; foreach $a: \$loop = (object)['iteration' => ++\$__n, 'index' => \$__n - 1, 'first' => \$__n === 1]; ?>";
            case 'for': return "<?php for $a: ?>";
            case 'if': return "<?php if $a: ?>";
            case 'elseif': return "<?php elseif $a: ?>";
            case 'isset': return "<?php if (isset($i)): ?>";
            case 'checked': return "<?php if ($i) echo 'checked'; ?>";
            case 'json': return "<?php echo json_encode($i, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE); ?>";
            case 'selected': return "<?php if ($i) echo 'selected'; ?>";
            case 'error': return '<?php if (false): $message = ""; ?>';
            case 'push': return "<?php \$__bol[] = 'yigin_'.$i; ob_start(); ?>";
            case 'stack': return "<?php echo \$GLOBALS['BOL']['yigin_'.$i] ?? ''; ?>";
        }
    }, $s);
    $s = str_replace(['@endsection', '@endpush'], "<?php \$GLOBALS['BOL'][array_pop(\$__bol)] = ob_get_clean(); ?>", $s);
    $s = str_replace('@endforeach', '<?php endforeach; $loop = array_pop($__ls); $__n = array_pop($__ns); ?>', $s);
    $s = str_replace(['@endfor', '@endif', '@endisset', '@enderror', '@else', '@csrf'], ['<?php endfor; ?>', '<?php endif; ?>', '<?php endif; ?>', '<?php endif; ?>', '<?php else: ?>', ''], $s);
    return $s;
}
function goster($ad, $vars = []) {
    $dosya = $GLOBALS['PROJE'].'/resources/views/'.str_replace('.', '/', $ad).'.blade.php';
    $kod = derle(file_get_contents($dosya));
    $f = function ($__kod, $__v) { extract($__v, EXTR_SKIP); $__ext = null; $__bol = []; ob_start(); eval('?>'.$__kod); $o = ob_get_clean(); return [$o, $__ext, get_defined_vars()]; };
    [$o, $ext, $v] = $f($kod, $vars + ['branslar' => config('branslar')]);
    if ($ext) { unset($v['__kod'], $v['__v'], $v['__ext'], $v['o']); return goster($ext, $v); }
    return $o;
}
function yaz($dosya, $gorunum, $rota, $vars = []) {
    $GLOBALS['BOL'] = []; $GLOBALS['ROTA'] = $rota;
    file_put_contents($GLOBALS['CIKTI'].'/'.$dosya, goster($gorunum, $vars));
    echo "  $dosya\n";
}
$GLOBALS['CIKTI'] = $CIKTI;
@mkdir($CIKTI, 0777, true);
yaz('index.html', 'anasayfa', 'anasayfa');
yaz('sigortalar.html', 'sigortalar', 'sigortalar');
yaz('hakkimizda.html', 'hakkimizda', 'hakkimizda');
yaz('iletisim.html', 'iletisim', 'iletisim');
yaz('kvkk.html', 'kvkk', 'kvkk');
yaz('hasar-destek.html', 'hasar', 'hasar');
yaz('sss.html', 'sss', 'sss');
yaz('kampanya.html', 'kampanya', 'kampanya');
yaz('404.html', 'errors.404', '404');
foreach (config('branslar') as $slug => $b) {
    $dig = array_slice(array_diff_key(config('branslar'), [$slug => 1]), 0, 3, true);
    yaz("sigorta-$slug.html", 'brans', 'brans', ['slug' => $slug, 'b' => $b, 'digerleri' => $dig]);
}
