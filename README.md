# Agenda Cultural CG

O Agenda Cultural CG é um sistema desenvolvido para divulgar e gerenciar eventos culturais na cidade de Campo Grande - MS.

O projeto permite que organizadores cadastrem eventos, curadores analisem as solicitações e administradores gerenciem categorias e curadores.

## Tecnologias utilizadas

- HTML
- CSS
- JavaScript
- PHP
- MySQL
- XAMPP

## Funcionalidades

- Cadastro e login de usuários.
- Acesso de acordo com o perfil do usuário.
- Cadastro de eventos por organizadores.
- Acompanhamento dos eventos cadastrados.
- Aprovação e reprovação de eventos pelos curadores.
- Justificativa para eventos reprovados.
- Gerenciamento de curadores pelo administrador.
- Cadastro e remoção de categorias.
- Listagem pública somente de eventos aprovados.
- Filtros de eventos por categoria e data.
- Página com detalhes dos eventos.

## Como executar o projeto

1. Instale o XAMPP.
2. Copie a pasta do projeto para a pasta `htdocs`.
3. Inicie o Apache e o MySQL no XAMPP.
4. Acesse o phpMyAdmin pelo endereço `http://localhost/phpmyadmin`.
5. Crie um banco de dados chamado `agenda_cultural_cg`.
6. Importe o arquivo `agenda_cultural_cg_seguro.sql`.
7. Confira as configurações de conexão no arquivo `config/conexao.php`.
8. Abra o projeto no navegador:

`http://localhost/RotaCulturalCG/`

## Banco de dados

O sistema utiliza MySQL para armazenar os usuários, categorias e eventos cadastrados.

O arquivo `agenda_cultural_cg_seguro.sql` contém a estrutura e dados de demonstração do banco.

**Observação:** as contas de demonstração desse arquivo não possuem senhas válidas. Configure as contas de acesso no ambiente local.

## Objetivo do projeto

Desenvolver uma plataforma para facilitar a divulgação de eventos culturais, contribuindo para o acesso à cultura e a organização de atividades em Campo Grande - MS.

---

Projeto acadêmico desenvolvido para a unidade curricular de Metodologias Ágeis.
