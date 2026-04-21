# SuperFaktura plugin pre OctoberCMS

Plugin pridava integraciu medzi OctoberCMS e-shopom a SuperFakturou. V aktualnej (prvej) verzii je urceny pre vytvaranie faktur v SuperFakture na zaklade objednavok z e-shopu.

## Aktualny stav (v1)

- kompatibilita: **OctoberCMS v1**
- API klient: **`superfaktura/apiclient` v`^1.0`**
- e-commerce podpora: **len `OFFLINE.Mall` plugin**
- plugin aktualne odosiela API requesty do SuperFaktury pri udalostiach objednavky z Offline/Mall

## Ako funguje integracia

Plugin pocuva udalosti z Offline/Mall a na ich zaklade spracuje objednavku do fakturacneho requestu pre SuperFakturu:

- `mall.order.created`
- `mall.order.payment_state.changed`

Po zachyteni udalosti sa spusti job, ktory pripravi data objednavky a odosle ich do SuperFaktura API.

## Instalacia

1. Nainstaluj plugin do OctoberCMS projektu.
2. Uisti sa, ze mas nainstalovany a aktivny plugin `OFFLINE.Mall`.
3. Uisti sa, ze je v projekte dostupny balik:

```bash
composer require superfaktura/apiclient:^1.0
```

## Konfiguracia

V administracii OctoberCMS otvor nastavenia pluginu **SuperFaktura** a vypln:

- `API Email`
- `API Key`
- `Company ID`
- `Auto create invoice after paid`

Bez spravnych API udajov nebude mozne vytvarat faktury cez SuperFaktura API.

## Obmedzenia prvej verzie

- podporovana je iba integracia cez `OFFLINE.Mall`
- plugin je cieleny na OctoberCMS v1
- implementacia je zamerana na zakladny odosielaci tok do SuperFaktury

## Planovany rozvoj

V dalsich verziach sa planuje:

- podpora pre **OctoberCMS v2, v3 a v4**
- rozsirenie e-commerce integracie o balik **Shopaholic**
- postupne rozsirenie funkcionalit fakturacneho workflow
