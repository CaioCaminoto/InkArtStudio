<?php

// configuracoes do estudio lidas do .env (nada de senha escrita no codigo)
return [
    'admin_nome' => env('ADMIN_NOME', 'Administrador InkArt'),
    'admin_email' => env('ADMIN_EMAIL', 'admin@inkart.test'),
    'admin_senha' => env('ADMIN_SENHA'),
];
