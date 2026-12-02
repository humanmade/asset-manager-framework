# Contributing

## Building the JavaScript

`build/` is committed. After changing anything in `src/`, rebuild with Node 16 and commit the result:

```sh
npm ci
npm run build
```

## Cutting a release

1. Make sure everything for the release is merged to `master`, including a fresh build of `build/`.
2. Go to Actions, choose the Release workflow and select Run workflow.
3. Enter the version without a leading `v`, for example `0.14.0`.

The workflow then:

- stops if the tag already exists, because tags are never moved
- rebuilds the JavaScript and stops if it differs from the committed `build/`
- replaces `__VERSION__` in the `plugin.php` header with the version
- commits that on a release commit and pushes only the tag, so `master` keeps the placeholder
- publishes a GitHub release with generated notes and an `asset-manager-framework-<version>.zip` attached

Packagist picks up the new tag on its own. The zip installs on a WordPress site without Composer or npm. `.gitattributes` decides which files are left out of it.

Do not edit the `Version` header in `plugin.php` by hand. It stays as `__VERSION__` on `master`.
