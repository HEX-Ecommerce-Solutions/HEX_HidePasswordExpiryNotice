# Magento 2 — Ocultar aviso de expiração de senha

| | |
| --- | --- |
| Pacote | `hex-ecommerce/module-hide-password-expiry-notice` |
| Módulo | `HEX_HidePasswordExpiryNotice` |
| Versão | 1.0.0 |
| Compatibilidade | Magento Open Source / Adobe Commerce 2.4.x |
| PHP | 8.1 ou superior |
| Licença | OSL-3.0 ou AFL-3.0 (dupla, à sua escolha) |

## O problema

Quando a política de senha do admin está configurada com validade, o Magento exibe em todas as páginas do painel a mensagem:

```
It's time to change your password.
```

Em instalações com SSO, usuários provisionados por script ou contas de integração, o aviso não corresponde ao uso real e permanece na tela mesmo quando a troca de senha é feita por outro caminho.

## O que o módulo faz

- Adiciona um observer em `controller_action_predispatch`, registrado apenas em `adminhtml`.
- Remove essa mensagem específica pelo identificador `Magento\User\Model\User::MESSAGE_ID_PASSWORD_EXPIRED`.
- Não toca na política de senha: a expiração continua valendo, o Magento continua registrando e bloqueando como antes. O que sai é somente o aviso na tela.

## Requisitos

- Magento Open Source ou Adobe Commerce 2.4.x
- PHP 8.1, 8.2 ou 8.3

## Instalação

```
composer require hex-ecommerce/module-hide-password-expiry-notice
php bin/magento module:enable HEX_HidePasswordExpiryNotice
php bin/magento setup:upgrade
php bin/magento setup:di:compile
php bin/magento cache:flush
```

### Instalação manual

Copie o conteúdo do pacote para `app/code/HEX/HidePasswordExpiryNotice/` e rode os mesmos comandos, sem a linha do `composer require`.

## Depois de instalar

Entre no admin com um usuário cuja senha esteja vencida: a mensagem fixa não aparece mais, e a política de expiração segue ativa.

## Configuração

Nenhuma. O módulo não tem tela de configuração.

## Desinstalação

```
php bin/magento module:disable HEX_HidePasswordExpiryNotice
composer remove hex-ecommerce/module-hide-password-expiry-notice
```

## Licença

Licença dupla OSL-3.0 ou AFL-3.0, à sua escolha. Veja `LICENSE.txt`.

## Suporte

Issues: https://github.com/HEX-Ecommerce-Solutions/HEX_HidePasswordExpiryNotice/issues
E-mail: contato@hexcommerce.com.br
