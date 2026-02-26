# Configuració Stripe

Per activar el pagament amb Stripe (mode test):

1. **Crea un compte** a [stripe.com](https://stripe.com) (gratuït)

2. **Obtén les claus de test** a [dashboard.stripe.com/test/apikeys](https://dashboard.stripe.com/test/apikeys)

3. **Configura les claus**:
   - Copia `config/stripe.example.php` a `config/stripe.php`
   - O edita directament `config/stripe.php` i afegeix les teves claus:
     - `secret_key`: comença amb `sk_test_`
     - `publishable_key`: comença amb `pk_test_`

4. **Targetes de prova** (no es cobren pagaments reals):
   - Èxit: `4242 4242 4242 4242`
   - Rebuig: `4000 0000 0000 0002`
   - Data i CVV: qualsevol valor futur

## Instal·lació (si no tens Composer)

```bash
php composer.phar install
```

O amb Composer global:
```bash
composer install
```
