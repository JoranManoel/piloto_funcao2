
# Sistema de Almoxarifado - Projeto Base

Este é o sistema **atualmente em uso** pela empresa do setor de materiais de
limpeza. Ele foi desenvolvido em **PHP puro**, seguindo o mesmo padrão simples
de API REST com arquivos separados por operação (sem uso de frameworks).

## Estrutura do projeto

```
almoxarifado/
├── config/
│   └── conexao.php          -> conexão com o banco (mysqli)
├── database/
│   ├── schema.sql            -> script de criação das tabelas
│   └── seed_usuario.php      -> cria o usuário administrador padrão
├── api/
│   ├── login.php              (POST)  -> autentica um usuário
│   ├── produtos.php            (GET)  -> lista todos os produtos
│   ├── produto.php             (GET)  -> busca produto por id
│   ├── inserir_produto.php    (POST)  -> cadastra produto
│   ├── atualizar_produto.php   (PUT)  -> atualiza produto
│   ├── apagar_produto.php   (DELETE)  -> remove produto
│   ├── entrada_produto.php    (POST)  -> registra entrada em estoque
│   ├── saida_produto.php      (POST)  -> registra saída em estoque
│   └── movimentacoes.php       (GET)  -> lista movimentações
└── docs/                      -> (vazio - para as entregas da prova)
```

## Como colocar para rodar

1. Suba o MySQL/MariaDB e crie o banco executando `database/schema.sql`.
2. Acesse `database/seed_usuario.php` uma vez pelo navegador (ou
   `php seed_usuario.php` no terminal) para criar o usuário administrador
   padrão:
   - **email:** admin@almoxarifado.com
   - **senha:** admin123
3. Coloque a pasta `api/` para rodar em um servidor PHP (Apache/XAMPP/`php -S`).
4. Teste os endpoints com Postman/Insomnia ou `curl`, por exemplo:

```
curl -X GET http://localhost/almoxarifado/api/produtos.php
curl -X POST http://localhost/almoxarifado/api/login.php \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@almoxarifado.com","senha":"admin123"}'
```

## Observações sobre o estado atual do sistema

Este projeto representa o sistema **como ele é hoje** na empresa, com as
limitações descritas na situação-problema da avaliação. Ele **não** deve ser
considerado a solução esperada — faz parte do desafio identificar e corrigir
esses pontos, entre outros que forem necessários.
