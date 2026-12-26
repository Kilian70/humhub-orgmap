# CHANGELOG

All notable changes to this project will be documented in this file.

The format is based on **Keep a Changelog** and follows **Semantic
Versioning** where practical.

------------------------------------------------------------------------

## [1.4.16]

- Correct the browser tests for fullscreen and saving a replacement background.
- Wait for the form's image-load timeout when testing broken background URLs.

## [1.4.15]

- Check replacement image URLs for existing backgrounds and show the detected
  dimensions, aspect ratio and a proportional size proposal.
- Apply the proposed size only on confirmation and preserve the background position.

## [1.4.14]

- Temporarily disable saving while measuring an external background image.
- Explain failed or timed-out image loads and allow manual dimensions.
- Add an optional aspect-ratio lock for width and height.

## [1.4.13]

- Centre the map frame around fitted background images, including in mobile Split view.
- Place new backgrounds automatically. Keep their coordinates fixed in the form
  and allow width and height adjustments under Advanced.
- Verified locally on HumHub 1.19.6 with Firefox.

## [1.4.12] - 2026-12-24

### Fixed

- Use the current HumHub 1.19 Space image API for organization map nodes.
- Correct the core API-check target for the unpublished HumHub 1.20 development
  revision and the central rule-status workflow.

### Tested

- Extend runtime checks to HumHub 1.19.6 including PHP 8.5. Retain the
  HumHub 1.19.3 and 1.19.4 checks with PHP 8.2 and 8.3.
- Verify Space image initialization and HumHub's core icon picker.
- The minimum HumHub version is 1.19. A HumHub 1.20 runtime test is pending.

## [1.4.11]

- Preserve OrgMap data on deactivation and offer an explicit, confirmed data
  removal action for system administrators with OrgMap management permission.
- Replace the direct Select2 dependency, update legacy button styles and adapt
  the legacy upload path for HumHub 1.20.
- Use static PHPUnit data providers and integrate the humhub-ai-dev checks.
- Build a clean installation ZIP without development files.

## [1.4.10] - 2026-11-08

### Fixed

- Remove the remaining JavaScript initialization calls for the retired custom
  icon picker after switching to HumHub's core picker.

------------------------------------------------------------------------

## [1.4.9] - 2026-11-08

### Changed

- Use HumHub's icon renderer and icon picker instead of fixed Font Awesome
  markup and lists, allowing HumHub 1.20 to provide Tabler Icons.
- Remove HumHub 1.18 support; the minimum supported version is now 1.19.

------------------------------------------------------------------------

## [1.4.8] - 2026-11-08

### Improved

- Hinweis auf verborgene ausgewählte Bilder mit expliziter Korrekturschaltfläche.
- Hinweis bei Elementen ausserhalb der Karte und klare Beschriftungen für
  Mittelpunkt, Einzelhintergrund und gemeinsame Karteneinpassung.
- Bestehende Werte bleiben bis zur bewussten Bearbeitung unverändert.

## [1.4.7] - 2026-11-08

### Fixed

- Automatically archive verified historical migration leftovers from overlay uploads
  before web/module migration discovery; preserve all originals in unique batches.
  Reject changed files, symlinks and unsafe/unwritable paths. Add a file-only
  `orgmap-migration/prepare` preflight for global CLI updates.


## [1.4.6] - Unreleased

The reviewed compatibility corrections below are assigned to version 1.4.6
to distinguish them from the original 1.4.5 installation. No release or deployment
has been performed.

### Fixed


- Retain Space IDs on OrgMap nodes after Core Space deletion; keep orphaned
  nodes and their files inaccessible. Repair existing Space foreign keys without
  rewriting records, other constraints or original files.
- Convert node and connection label movements into local coordinates at the
  current zoom, preserving existing stored positions and failed-save rollback.

- Load tree assets on direct standalone tree requests so search and group toggles
  work on both supported HumHub versions. Ignore non-element mouse event targets
  without losing tree hover highlighting.

- Correct the Codeception permission-test user and form lifecycle; retain strict
  positive assertions and allow explicitly marked isolated local databases.

- Use shared HumHub ActiveRecord facilities with an adapter for the existing
  integer metadata columns. Retain historical creation values and unknown authors;
  track real edits without treating no-op saves as historical changes.
- Use HumHub form, widget, HTML and asset base classes while retaining native
  dropdown change events, client validation, node connection selections during
  serialization and synchronous script loading at the end of the page.

- Handle failed position/label saves, expired sessions and HumHub user gates;
  restore the last confirmed layout and show an accessible error message.
- Initialize replacement map elements after PJAX without accumulating tree,
  panning, dragging or view-switch handlers.
- Correct tree search result announcements and Space about links; use the
  version-appropriate Space image API, including 1.19 image events.
- Check preview decoding against the actual PHP memory budget; keep originals
  usable when optional optimization is skipped.
- Align node dimensions with workspaces up to 10,000 pixels and icon validation
  with the existing 100-character column. Retain unchanged historical dimensions
  and reject invalid requested sizes without partial position updates.
- Pin the reusable runtime workflow and configure HumHub 1.18.0, 1.18.6 and
  1.19.0 with PHP 8.2/8.3. Replace the unverified 2.x compatibility claim.

- Route OrgMap images through HumHub's protected file storage on 1.18 and 1.19.
  Keep original uploads and store optimized background previews separately.
- Preserve tables, settings, migration history and images when disabling the
  module; reject destructive uninstall requests.
- Replace the executable legacy migration sequence with an additive upgrade.
  Keep the 35 published migration files unchanged in `migrations/legacy/`.
- Resolve existing table prefixes without renaming or merging tables; reject
  ambiguous layouts before making schema changes.
- Apply Space visibility to map, tree, administration, object validation and
  image access, including connections between nodes.

### Added

- Complete module Codeception results for HumHub 1.18.6 and 1.19.0 on PHP 8.3.30:
  59 tests and 226 assertions passed on each; see `docs/ai/REVIEW-CODECEPTION.md`.

- P3 metadata, form rendering, widget and asset integration regressions; see
  `docs/ai/REVIEW-P3.md`.

- P2 integration and headless browser regressions; details and limitations in
  `docs/ai/REVIEW-P2.md`.

- Isolated integration coverage for both supported HumHub versions, including
  legacy data retention, file import failures, permissions and module lifecycle.
- Upgrade and review notes in `docs/ai/REVIEW-P1.md`. Read them before deploying:
  copying this tree over an old installation without removing stale executable
  migration files is not a supported update procedure.

------------------------------------------------------------------------

## \[1.4.5\] - 2026-09-06

### Added

-   Automated permission checks for every OrgMap controller action
-   Upload validation tests for malformed, oversized and dimension-manipulated
    image files
-   An isolated lifecycle test covering module update, uninstall and reinstall

### Fixed

-   The main navigation now follows the global OrgMap view permission
-   Map and tree routes consistently enforce view access before running actions
-   Asset uploads now reject damaged images and unsafe pixel dimensions

------------------------------------------------------------------------

## \[1.4.4\] - 2026-08-26

### Fixed

-   Registered OrgMap permissions globally instead of exposing them in Space
    permission settings
-   Allowed users with the global OrgMap management permission to access all
    OrgMap administration and editing functions consistently
-   Saved node and connection changes atomically to prevent partial updates
-   Corrected the asset administration table and removed its per-row database
    queries
-   Escaped parent organ names in the administration view
-   Added HumHub-compliant database and uploaded-file cleanup on module disable

------------------------------------------------------------------------

## \[1.4.3\] - 2026-08-26

### Fixed

-   Fitting the workspace now consistently uses the same visible background
    as the map view
-   Printed mixed-image nodes retain their configured image opacity, color
    opacity and blend mode

------------------------------------------------------------------------

## \[1.4.2\] - 2026-08-25

### Added

-   Two-finger pinch zoom and simultaneous camera movement for OrgMap on
    touch devices

------------------------------------------------------------------------

## \[1.4.1\] - 2026-08-18

### Added

-   HumHub runtime tests for fresh module migrations and the node lifecycle
-   Automated compatibility tests for HumHub 1.18.4 and HumHub 1.19
    with PHP 8.2 and PHP 8.3

### Changed

-   GitHub quality checks now run with PHP 8.2 and PHP 8.3

------------------------------------------------------------------------

## \[1.4.0\] - 2026-08-16

### Released

-   First stable OrgMap 1.4 release
-   Verified installation and map editing on clean HumHub 1.18
-   Compatible with HumHub 1.18, HumHub 1.19 and later supported versions
-   Includes the accessibility, responsive workspace, printing, menu
    visibility and node appearance improvements from the 1.4 beta series

------------------------------------------------------------------------

## \[1.4.0-beta.7\] - 2026-08-16

### Changed

-   Print output is automatically scaled to one A4 landscape page
-   Print images are fully loaded and decoded before the print dialog opens
-   Print layers use stable opacity and blending for reliable image output

### Fixed

-   Small print output when browser scaling was set to 100 percent
-   Maps split across two printed pages
-   Images intermittently missing from PDF or physical print output

------------------------------------------------------------------------

## \[1.4.0-beta.6\] - 2026-08-16

### Added

-   Separate color and image transparency controls for nodes
-   Dedicated OrgMap module image for HumHub's module overview
-   Configurable main-menu visibility: hidden, administrators only, or all
-   Configure button in HumHub's module administration

### Changed

-   Existing node transparency values are migrated without changing the
    current appearance of color, image, or mixed nodes
-   Map workspaces use their rendered footprint to avoid unused white space
-   Fullscreen maps also consider the available viewport height

------------------------------------------------------------------------

## \[1.4.0-beta.5\] - 2026-08-15

### Changed

-   Background-fitted maps now scale proportionally to the available map
    width on different screen sizes
-   Smaller background images can be enlarged moderately to use the
    available map area

### Fixed

-   Excessive white margins introduced by fitting wide maps to the
    available browser height
-   Inconsistent map width caused by the scroll container box model

------------------------------------------------------------------------

## \[1.4.0-beta.4\] - 2026-08-15

### Added

-   Workspace size option to fit the map deliberately to the background

### Changed

-   Workspace dimensions are now resolved centrally for the map, editor,
    new nodes and background-image optimization
-   Fitting the workspace preserves the complete visual node arrangement
    and never runs automatically after an image change
-   Background-fitted maps also reduce the visible scroll area to the
    scaled image height instead of retaining unused white space

### Fixed

-   White area on the right in split view caused by a restored horizontal
    scroll position after changing the view mode

------------------------------------------------------------------------

## \[1.4.0-beta.3\] - 2026-08-15

### Changed

-   Added a dedicated lightweight asset bundle for OrgMap administration
-   Map, camera, connection and interaction scripts now load only on map pages

### Fixed

-   Broken map initialization after opening a node edit form or line settings
-   Incorrect scaling after returning from administration to the map
-   Unsafe workspace measurements on pages without a map

------------------------------------------------------------------------

## \[1.4.0-beta.2\] - 2026-08-15

### Fixed

-   Incorrect map scaling after switching from navigation to map or split view
-   Stale map position after returning from OrgMap administration
-   Missing recalculation after browser cache restoration, tab restoration and PJAX navigation

------------------------------------------------------------------------

## \[1.4.0-beta.1\] - 2026-08-14

### Added

-   Image source option for nodes without a background image
-   Centered initial position for newly created nodes

### Changed

-   Default node opacity is now 100 percent
-   Responsive map positioning for mobile and different viewport sizes
-   Print layout, colors and connection visibility

### Fixed

-   SVG connections being clipped or covered after loading and editing
-   Incorrect map position before background images finished loading
-   Excessive empty space above the map on iPhone
-   Missing arrows and unreadable legend text in printed output

------------------------------------------------------------------------

## \[1.3.1\] - 2026-07-21

### Changed

-   Updated TopMenu registration to the HumHub 1.19 menu API
-   Replaced the deprecated array entry with `MenuLink` and `addEntry()`
-   Added the unique menu ID `topmenu-orgmap`
-   Updated active-state detection to use PHP nullsafe access

### Fixed

-   Dashboard startup failure caused by the removed `TopMenu::addItem()` method

------------------------------------------------------------------------

## \[1.3.0\] - 2026-07-19

### Added

-   Accessible landmarks, table captions and relationship descriptions
-   Keyboard operation for icon selection, tree groups and node resizing
-   Live announcements for search results and map zoom
-   Support for reduced motion and Windows high-contrast mode
-   Accessible form error summaries and scrollable regions

### Changed

-   Clear visual distinction between focus, selection and active views
-   Improved text size, subtitle contrast and dark-mode focus styles
-   Correct heading hierarchy and semantic controls throughout the module
-   New-tab links are announced before activation

### Fixed

-   Hidden node content caused by overriding screen-reader labels
-   Dead links appearing in the keyboard navigation order
-   Invalid interactive nesting in map edit mode
-   Missing image alternatives and form label associations
-   Invalid toolbar and map container markup

------------------------------------------------------------------------

## \[1.2.0\] - 2026-07-11

### Added

-   Fullscreen presentation mode
-   Landscape print and PDF output
-   Extended tree search with live result count
-   Keyboard navigation with arrow, Home and End keys
-   Accessible focus, active-state and group controls

### Fixed

-   Space fallback links for older nodes without an explicit link type
-   Active navigation state after keyboard, PJAX and browser navigation
-   Print clipping caused by transform-based scaling

------------------------------------------------------------------------

## \[1.1.0\] - 2026-07-11

### Changed

-   Hardened permissions, uploads, output encoding and JSON endpoints
-   Improved connection rendering, zoom behavior and live path updates
-   Reduced database queries in map, tree and connection rendering
-   Added model-level relation and hierarchy validation
-   Added cleanup and foreign-key migration for database integrity

------------------------------------------------------------------------

## \[1.0.0\] - 2026-06-30

### Added

-   Initial public release of ORGMAP
-   Interactive organization map
-   Drag & Drop positioning of nodes
-   Zoom and pan navigation
-   Tree, Map and Split views
-   Organization management
-   Asset management
-   Background nodes and panels
-   Connection editor
-   Multiple connection types
-   Custom connection labels
-   Connection arrows and line styles
-   Workspace configuration
-   Guest access support
-   Dark mode support
-   Responsive layout
-   Internationalization (i18n)
-   English and German translation structure
-   Centralized ActionButtonHelper
-   Unified administration interface
-   SVG-based connection rendering

### Changed

-   Unified administration buttons and styling
-   Standardized button sizes
-   Improved connection editing workflow
-   Improved workspace controls
-   Improved tree navigation
-   Improved mobile usability

### Fixed

-   Connection rendering issues
-   Connection label positioning
-   Tree navigation behaviour
-   Background rendering
-   Various UI consistency improvements
-   General bug fixes and stability improvements
