<?php

/**
 * Theme asset resolver.
 *
 * @author    Justin Tadlock <justintadlock@gmail.com>
 * @copyright Copyright (c) 2026, Justin Tadlock
 * @license   https://www.gnu.org/licenses/gpl-2.0.html GPL-2.0-or-later
 * @link      https://github.com/x3p0-dev/x3p0-asset
 */

declare(strict_types=1);

namespace X3P0\Asset;

/**
 * Resolves asset paths against the active theme, letting a child theme override
 * a bundled file by shipping its own copy at the same relative path. The
 * child-overridable counterpart to {@see ParentThemeAssetResolver}.
 */
final class ThemeAssetResolver extends AssetResolver
{
	/**
	 * @inheritDoc
	 */
	public function path(string $relative = ''): string
	{
		return get_theme_file_path($relative);
	}

	/**
	 * @inheritDoc
	 */
	public function url(string $relative = ''): string
	{
		return get_theme_file_uri($relative);
	}
}
