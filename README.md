# Kenda teacher

A block for Moodle with the teachers of a course, their office hours and a way to write to them. It belongs to the
[Kenda theme](https://github.com/Nexterday/moodle-theme_kenda) and was also tested with Boost. A hobby project, inspired by
watching a little kid navigate a Moodle LMS.

> [!IMPORTANT]
> **Part of Kenda.** This block needs the theme and the engine. The other blocks are optional:
>
> - **[Kenda theme](https://github.com/nexterday/moodle-theme_kenda)** (`theme_kenda`), required: the look, the dashboard, courses and navigation
> - **[Kenda engine](https://github.com/nexterday/moodle-local_kenda)** (`local_kenda`), required: presets for kids, school, university, training, enterprise and medicine, the Studio, your own links, the inbox and the overviews for teaching and administration
> - **[Next step](https://github.com/nexterday/moodle-block_kenda_nextup)** (`block_kenda_nextup`): a block with what comes next in a course
> - **[Quick links](https://github.com/nexterday/moodle-block_kenda_vault)** (`block_kenda_vault`): a block with links and icons

**Status:** development version 0.1.1, not ready for production.

![The block Your teachers](docs/screenshots/block.png)

## What it does

- **Who teaches.** Name and picture of up to five people who can see all grades of the course. In courses with separate groups,
  students only see those of their groups.
- **When to reach them.** A text with the office hours, in the settings of the block.
- **A short way.** A button to write a message, and a mark for people who are online.

The block respects the settings of the site: without messaging there is no button, and nobody is shown as online if the last access
is hidden or if a person hides from others.

## Requirements

- Moodle 5.0 to 5.3
- PHP 8.2 or later, as required by your Moodle version
- The Kenda theme (`theme_kenda`) and its companion plugin (`local_kenda`) have to be installed. The theme does not have to be
  in use.

## Tested with

In December 2026, with automatic tests. "Not tested" does not mean that it fails, only that nobody has tried.

| | Tested | Not tested |
| --- | --- | --- |
| Moodle | 5.0.12 and 5.3.2 | 5.1, 5.2 |
| PHP | 8.3 | 8.2, 8.4 |
| Database | MariaDB 11.4, PostgreSQL 17 | MySQL |
| Browser | Firefox 162 with Moodle 5.3, Chromium 156 with Moodle 5.0 and 5.3, both on Linux | Safari, Edge, Chrome on Windows and macOS |
| Device | Windows of the size of a computer and of a phone | Real phones and tablets, the Moodle app |
| Theme | Kenda and Boost | All others |

## Quality

| What | How much (version 0.1.1) |
| --- | --- |
| Unit tests | 5 tests with 21 checks, on Moodle 5.0 and 5.3 with PostgreSQL |
| Browser tests | 2 scenarios with 28 steps in Chrome, on Moodle 5.0 and 5.3 |

Not tested: real phones, MySQL. These numbers do not replace a trial on your own site. The [test plan](docs/TEST_PLAN.md) says how to repeat the tests.

## Installation

1. Install the Kenda theme and `local_kenda`.
2. Copy this plugin to `blocks/kenda_instructor` (`public/blocks/kenda_instructor` in Moodle 5.1 and later).
3. Open **Site administration > Notifications** and follow the steps.

## Using the block

The block can be added to courses and activities, once on each page.

| Setting | What it changes |
| --- | --- |
| Office hours | Text for everybody who can see the block |
| Number of teachers | From one to five |

## Capabilities

| Capability | Allows to | Default roles |
| --- | --- | --- |
| `block/kenda_instructor:addinstance` | Add the block to a page | Teacher, manager |

## Privacy

The block does not store data about people. Office hours are part of the settings of the block and of backups of the course.

## Limitations

- All teachers of a course share one text with office hours.
- Teachers do not see themselves in the list.

## Contributing and support

See [CONTRIBUTING.md](CONTRIBUTING.md) and [SUPPORT.md](SUPPORT.md). Report security problems as described in
[SECURITY.md](SECURITY.md).

## License

Copyright 2026 [Nexterday](https://github.com/Nexterday). GNU GPL v3 or later, see [LICENSE](LICENSE).
Use at your own risk.
