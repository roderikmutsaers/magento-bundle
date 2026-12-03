# Roderik Magento Bundle

Symfony-bundle die pushes van de Magento-module `Roderik_RMKoppeling` ontvangt.

## Endpoint
`POST /api/magento/sync`

Beveiligd met OAuth2 (Bearer token) via `league/oauth2-server-bundle`.

### Voorbeeld payload
```json
{
  "entity": "customer",
  "event": "update",
  "timestamp": 1733220000,
  "data": {
    "entity_id": 42,
    "email": "klant@example.com",
    "firstname": "Jan",
    "lastname": "Jansen",
    "has_orders": true
  }
}
```

## Installatie
1. Bundle registreren in `config/bundles.php`:
   ```php
   Roderik\MagentoBundle\RoderikMagentoBundle::class => ['all' => true],
   ```
2. Doctrine mapping toevoegen (of attributes gebruiken zoals hier).
3. Migratie draaien voor tabel `roderik_incoming_sync`.
4. In `security.yaml` het pad `/api/magento` beschermen met `oauth2: true`.

De controller is generiek: elke `entity` (order, customer, product, invoice, creditmemo, shipment, stock, ...) wordt opgeslagen in `IncomingSync`.  
Je eigen verwerking kan filteren op `entity` en `event`.
