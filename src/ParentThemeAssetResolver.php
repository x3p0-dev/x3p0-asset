<?php

/**
 * Parent theme asset resolver.
 *
 * @author    Justin Tadlock <justintadlock@gmail.com>
 * @copyright Copyright (c) 2026, Justin Tadlock
 * @license   https://www.gnu.org/licenses/gpl-2.0.html GPL-2.0-or-later
 * @link      https://github.com/x3p0-dev/x3p0-asset
 */

declare(strict_types=1);

namespace X3P0\Asset;

/**
 * Resolves asset paths against the parent theme directory, so built files are
 * always loaded from the theme that ships them even when a child theme is
 * active. The parent-pinned counterpart to {@see ThemeAssetResolver}.
 */
final class ParentThemeAssetResolver extends AssetResolver
{
	/**
	 * @inheritDoc
	 */
	public function path(string $relative = ''): string
	{
		return get_parent_theme_file_path($relative);
	}

	/**
	 * @inheritDoc
	 */
	public function url(string $relative = ''): string
	{
		return get_parent_theme_file_uri($relative);
	}
}
