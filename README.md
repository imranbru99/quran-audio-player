# Tilawahplay

Tilawahplay queues a reciter and a surah, names the riwayah, and stores the minute where you paused. It keeps the log, not the audio file.

![List in Tilawahplay](docs/screenshots/list.svg)

![Form in Tilawahplay](docs/screenshots/form.svg)

![Pocket view of Tilawahplay](docs/screenshots/pocket.svg)

Tilawahplay is a Islam desk for **Quran Audio Player**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Audio** and **Households**.

## The work this week

3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.

In Tilawahplay, that week is not a banner. You open **Audio** and write **Reciter** while the date is still true. Tilawahplay queues a reciter and a surah, names the riwayah, and stores the minute where you paused. It keeps the log, not the audio file.

## Screens

The three pictures are this product. The list shows saved audio rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Reciter | `reciter_name` | string | written by the steward |
| Surah | `surah_name` | string | written by the steward |
| Riwayah | `riwayah` | select | hafs, warsh, qalun |
| Heard | `heard_on` | date | written by the steward |
| Paused minute | `paused_minute` | int | written by the steward |
| Finished | `finished` | bool | written by the steward |
| Remark | `remark` | text | written by the steward |

**Reciter.** On the Audio form this is the string a steward fills for Tilawahplay. A saved example from the seeder looks like: Reciter 1.

**Surah.** On the Audio form this is the string a steward fills for Tilawahplay. A saved example from the seeder looks like: Surah 1.

**Riwayah.** On the Audio form this is the select a steward fills for Tilawahplay. A saved example from the seeder looks like: hafs.

**Heard.** On the Audio form this is the date a steward fills for Tilawahplay. A saved example from the seeder looks like: 2026-12-02.

**Paused minute.** On the Audio form this is the int a steward fills for Tilawahplay. A saved example from the seeder looks like: 3.

**Finished.** On the Audio form this is the bool a steward fills for Tilawahplay. A saved example from the seeder looks like: yes.

**Remark.** On the Audio form this is the text a steward fills for Tilawahplay. A saved example from the seeder looks like: Notes for remark on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Reciter | Surah | Riwayah | Heard | Paused minute | Finished | Remark |
| --- | --- | --- | --- | --- | --- | --- |
| Reciter 1 | Surah 1 | hafs | 2026-12-02 | 3 | yes | Notes for remark on record 1. |
| Reciter 2 | Surah 2 | warsh | 2026-12-03 | 7 | no | Notes for remark on record 2. |
| Reciter 3 | Surah 3 | qalun | 2026-12-04 | 11 | yes | Notes for remark on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Households** keeps the people around the practice: name, role, masjid, a way to reach them, whether they are active, and a short note. Roles for this faith are household, imam, teacher, student, guest. A record in Audio can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts audio rows and households.
3. Open **Audio**. Edit a seeded row or create one.
4. Fill Reciter, Surah, Riwayah, Heard, Paused minute, Finished, Remark.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Honest limits

Moon sighting can move Ramadan, Shawwal, and Dhul Hijjah by a day. Calculation methods for salah differ by city. This desk stores the method and the time you used. It does not issue a fatwa.

Tilawahplay does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `recitation_plays` when a household asks for its own copy.
- Remind stewards the day before a dated **Surah** falls due.
- Let two people edit the same Tilawahplay row without overwriting each other’s last note.
- Keep a weekly digest that lists open audio rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

