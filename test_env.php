<?php
require __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;
use Orhanerday\OpenAi\OpenAi;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$client = new OpenAi($_ENV['OPENAI_API_KEY']);

$raw = $client->chat([
    'model'=>'gpt-3.5-turbo',
    'messages'=>[
        ['role'=>'user','content'=>'Say hello']
    ]
]);

echo "<pre>";
print_r($raw);
