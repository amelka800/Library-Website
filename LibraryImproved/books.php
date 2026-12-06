<?php
// Simple flat book spines, used on the green side panel
if (!function_exists('book_spines')) {
    function book_spines($class = 'art-books') {
        $books = [ // width, height, colour
            [50, 92,  '#4e7d4a'],
            [42, 152, '#a97c50'],
            [50, 122, '#7fa97a'],
            [60, 174, '#5c3b23'],
            [38, 106, '#cba382'],
            [50, 144, '#4e7d4a'],
            [44, 84,  '#8a5a38'],
            [50, 136, '#9dbf96'],
        ];
        $H = 176; $gap = 8; $x = 0; $svg = '';
        foreach ($books as [$w, $h, $c]) {
            $svg .= "<rect x='$x' y='" . ($H - $h) . "' width='$w' height='$h' rx='3' fill='$c'/>";
            $x += $w + $gap;
        }
        $vw = $x - $gap;
        return "<svg class='$class' viewBox='0 0 $vw $H' xmlns='http://www.w3.org/2000/svg' aria-hidden='true' preserveAspectRatio='xMinYMax meet'>$svg</svg>";
    }
}
?>