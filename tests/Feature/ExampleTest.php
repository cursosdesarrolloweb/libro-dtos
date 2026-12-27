<?php

test('la portada muestra los productos', function () {
    $this->get('/')->assertRedirect('/products');
});
