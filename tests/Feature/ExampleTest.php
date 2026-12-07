<?php

it('sends the home page to the request list', function () {
    $this->get('/')->assertRedirect('/tickets');
});
