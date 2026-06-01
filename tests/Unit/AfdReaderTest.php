<?php

use Lugsoft\AfdReader\AfdReader;

it('returns all records', function () {

    $afd = new AfdReader(
        __DIR__ . '/../Fixtures/afd.txt'
    );

    $data = $afd->getAll();

    print_r($data);

    expect($data)->toBeArray();
});
