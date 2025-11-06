<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PhpTest extends TestCase
{
    // public function test_je_test_naam() {
        //je test
    //}

    public function test_simpel_php() {
        $hallo = 'hallo';

        dd($hallo);
    }

    public function test_simpel_math() {
        $a = 1;
        $b = 2;

        $c = $a + $b;

        dd($c);
    }

    //for loop, while loop, for each, if (else)
}
