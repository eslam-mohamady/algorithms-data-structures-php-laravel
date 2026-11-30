<?php
require __DIR__ . '/../vendor/autoload.php';

use Capstone\Tokenizer;

print_r(Tokenizer::tokenize('The Laravel, is FAST; and PHP!'));
