# Leavelog

Leavelog is a leave request: who, the type, the days, and whether it was approved.

![List of Leave Tracker records in Leavelog](docs/screenshots/list.svg)

![New Leave form in Leavelog](docs/screenshots/form.svg)

![Pocket view of Leavelog](docs/screenshots/pocket.svg)

Leavelog is the Leave Tracker for a person in Porto. The only working list in the admin is **Leave**. Records live in `leave_requests`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Leavelog when they need person written down before the day moves on. Leavelog is a leave request: who, the type, the days, and whether it was approved. The city on the home page is Porto because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Leave, and add a row. Each row is one leave tracker entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Leavelog screens, not a shared mock. The list shows saved rows. The form shows a new leave entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Person, Type, Days, Approved.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Person | `person` | string | free value |
| Type | `kind` | select | annual, sick, unpaid |
| Days | `days` | int | free value |
| Approved | `approved` | bool | free value |

- **Person** (`person`) is the string a person fills when they are working in Leavelog. On the Leave screen it is not optional decoration. Example: Person 1.
- **Type** (`kind`) is the select a person fills when they are working in Leavelog. On the Leave screen it is not optional decoration. Example: annual.
- **Days** (`days`) is the int a person fills when they are working in Leavelog. On the Leave screen it is not optional decoration. Example: 3.
- **Approved** (`approved`) is the bool a person fills when they are working in Leavelog. On the Leave screen it is not optional decoration. Example: yes.

## A worked week

| Person | Type | Days | Approved |
| --- | --- | --- | --- |
| Person 1 | annual | 3 | yes |
| Person 2 | sick | 7 | no |
| Person 3 | unpaid | 11 | yes |

Read the first row as a real entry a person in Porto would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many leave rows exist.
3. Open **Leave**.
4. Create a row. Start with **Person**.
5. Fill Type, Days, Approved.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Leavelog does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on leave tracker.

## Road ahead

- Export the `leave_requests` table when a person asks for their own copy.
- Remind Porto users the day before a dated **Type** falls due.
- Let two people share one Leavelog login without overwriting each other's last edit.
- Add a quiet weekly email that lists open leave rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

