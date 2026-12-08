<?php

test('the homepage redirects to the student list', function () {

    $response = $this->get('/');

    $response->assertRedirect('/students');

});
