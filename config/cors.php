<?php

return [

  'paths' => ['api/*'],

  'allowed_methods' => ['POST'],

  'allowed_origins' => ['*'], // your actual domain

  'allowed_origins_patterns' => [],

  'allowed_headers' => ['*'],

  'exposed_headers' => [],

  'max_age' => 0,

  'supports_credentials' => false,

];
