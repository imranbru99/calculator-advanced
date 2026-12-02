# Calcnote

Calcnote saves a calculation you do not want to lose, the expression, and the result.

![List of Calculator Advanced records in Calcnote](docs/screenshots/list.svg)

![New Calc form in Calcnote](docs/screenshots/form.svg)

![Pocket view of Calcnote](docs/screenshots/pocket.svg)

Calcnote is the Calculator Advanced for a person in Chattogram. The only working list in the admin is **Calc**. Records live in `calc_notes`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Calcnote when they need label written down before the day moves on. Calcnote saves a calculation you do not want to lose, the expression, and the result. The city on the home page is Chattogram because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Calc, and add a row. Each row is one calculator advanced entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Calcnote screens, not a shared mock. The list shows saved rows. The form shows a new calc entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Label, Expression, Result, Note.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Label | `label` | string | free value |
| Expression | `expression` | string | free value |
| Result | `result` | string | free value |
| Note | `note` | text | free value |

- **Label** (`label`) is the string a person fills when they are working in Calcnote. On the Calc screen it is not optional decoration. Example: Label 1.
- **Expression** (`expression`) is the string a person fills when they are working in Calcnote. On the Calc screen it is not optional decoration. Example: Expression 1.
- **Result** (`result`) is the string a person fills when they are working in Calcnote. On the Calc screen it is not optional decoration. Example: Result 1.
- **Note** (`note`) is the text a person fills when they are working in Calcnote. On the Calc screen it is not optional decoration. Example: Notes for note on record 1..

## A worked week

| Label | Expression | Result | Note |
| --- | --- | --- | --- |
| Label 1 | Expression 1 | Result 1 | Notes for note on record 1. |
| Label 2 | Expression 2 | Result 2 | Notes for note on record 2. |
| Label 3 | Expression 3 | Result 3 | Notes for note on record 3. |

Read the first row as a real entry a person in Chattogram would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many calc rows exist.
3. Open **Calc**.
4. Create a row. Start with **Label**.
5. Fill Expression, Result, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Calcnote does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on calculator advanced.

## Road ahead

- Export the `calc_notes` table when a person asks for their own copy.
- Remind Chattogram users the day before a dated **Expression** falls due.
- Let two people share one Calcnote login without overwriting each other's last edit.
- Add a quiet weekly email that lists open calc rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

