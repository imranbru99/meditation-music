# Bowlnote

Bowlnote logs a sound used for sitting, the instrument, the minutes, and whether the group asked for silence afterward.

![List in Bowlnote](docs/screenshots/list.svg)

![Form in Bowlnote](docs/screenshots/form.svg)

![Pocket view of Bowlnote](docs/screenshots/pocket.svg)

Bowlnote is a Buddhism desk for **Meditation Music**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Sound** and **Circle**.

## The work this week

8 December 2026 is Bodhi Day for several Mahayana and Japanese communities, marking the Buddha's awakening. Vesak was observed earlier in 2026 and the date is not the same in every country. Theravada, Mahayana, and Vajrayana calendars are stored side by side here, not collapsed into one feast.

In Bowlnote, that week is not a banner. You open **Sound** and write **Piece** while the date is still true. Bowlnote logs a sound used for sitting, the instrument, the minutes, and whether the group asked for silence afterward.

## Screens

The three pictures are this product. The list shows saved sound rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Piece | `piece_name` | string | written by the steward |
| Instrument | `instrument` | select | bell, bowl, voice, silence, flute |
| Played | `played_on` | date | written by the steward |
| Minutes | `minutes` | int | written by the steward |
| Silence after | `silence_after` | bool | written by the steward |
| Player | `player` | string | written by the steward |
| Note | `note` | text | written by the steward |

**Piece.** On the Sound form this is the string a steward fills for Bowlnote. A saved example from the seeder looks like: Piece 1.

**Instrument.** On the Sound form this is the select a steward fills for Bowlnote. A saved example from the seeder looks like: bell.

**Played.** On the Sound form this is the date a steward fills for Bowlnote. A saved example from the seeder looks like: 2026-12-02.

**Minutes.** On the Sound form this is the int a steward fills for Bowlnote. A saved example from the seeder looks like: 3.

**Silence after.** On the Sound form this is the bool a steward fills for Bowlnote. A saved example from the seeder looks like: yes.

**Player.** On the Sound form this is the string a steward fills for Bowlnote. A saved example from the seeder looks like: Player 1.

**Note.** On the Sound form this is the text a steward fills for Bowlnote. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Piece | Instrument | Played | Minutes | Silence after | Player | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Piece 1 | bell | 2026-12-02 | 3 | yes | Player 1 | Notes for note on record 1. |
| Piece 2 | bowl | 2026-12-03 | 7 | no | Player 2 | Notes for note on record 2. |
| Piece 3 | voice | 2026-12-04 | 11 | yes | Player 3 | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the circle desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Circle** keeps the people around the practice: name, role, center, a way to reach them, whether they are active, and a short note. Roles for this faith are sitter, teacher, novice, supporter, guest. A record in Sound can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts sound rows and circle.
3. Open **Sound**. Edit a seeded row or create one.
4. Fill Piece, Instrument, Played, Minutes, Silence after, Player, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Circle** and check that the people on the rota are still marked active.

## Honest limits

Festival dates differ by country and by Theravada, Mahayana, or Vajrayana practice. The tradition is a field on the record for that reason.

Bowlnote does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `sound_sits` when a household asks for its own copy.
- Remind stewards the day before a dated **Instrument** falls due.
- Let two people edit the same Bowlnote row without overwriting each other’s last note.
- Keep a weekly digest that lists open sound rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

