# Quota

Quota sets a month target, what is in, and the gap you still have to close.

![List of Sales Goals records in Quota](docs/screenshots/list.svg)

![New Quota form in Quota](docs/screenshots/form.svg)

![Pocket view of Quota](docs/screenshots/pocket.svg)

Quota is the Sales Goals for a person in Nairobi. The only working list in the admin is **Quota**. Records live in `sales_quotas`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Quota when they need month written down before the day moves on. Quota sets a month target, what is in, and the gap you still have to close. The city on the home page is Nairobi because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Quota, and add a row. Each row is one sales goals entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Quota screens, not a shared mock. The list shows saved rows. The form shows a new quota entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Month, Target, In hand, Gap.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Month | `month` | string | free value |
| Target | `target` | decimal | free value |
| In hand | `in_hand` | decimal | free value |
| Gap | `gap_note` | text | free value |

- **Month** (`month`) is the string a person fills when they are working in Quota. On the Quota screen it is not optional decoration. Example: Month 1.
- **Target** (`target`) is the decimal a person fills when they are working in Quota. On the Quota screen it is not optional decoration. Example: 18.50.
- **In hand** (`in_hand`) is the decimal a person fills when they are working in Quota. On the Quota screen it is not optional decoration. Example: 18.50.
- **Gap** (`gap_note`) is the text a person fills when they are working in Quota. On the Quota screen it is not optional decoration. Example: Notes for gap on record 1..

## Sample entries

| Month | Target | In hand | Gap |
| --- | --- | --- | --- |
| Month 1 | 18.50 | 18.50 | Notes for gap on record 1. |
| Month 2 | 36.50 | 36.50 | Notes for gap on record 2. |
| Month 3 | 54.50 | 54.50 | Notes for gap on record 3. |

Read the first row as a real entry a person in Nairobi would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many quota rows exist.
3. Open **Quota**.
4. Create a row. Start with **Month**.
5. Fill Target, In hand, Gap.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Quota does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on sales goals.

## Later

- Export the `sales_quotas` table when a person asks for their own copy.
- Remind Nairobi users the day before a dated **Target** falls due.
- Let two people share one Quota login without overwriting each other's last edit.
- Add a quiet weekly email that lists open quota rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

