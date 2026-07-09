<?php

/**
 * Asset resolver.
 *
 * @author    Justin Tadlock <justintadlock@gmail.com>
 * @copyright Copyright (c) 2026, Justin Tadlock
 * @license   https://www.gnu.org/licenses/gpl-2.0.html GPL-2.0-or-later
 * @link      https://github.com/x3p0-dev/x3p0-asset
 */

declare(strict_types=1);

namespace X3P0\Asset;

use SplFileInfo;

/**
 * Resolves relative asset paths against a base location and mints the
 * {@see Asset} objects that live there. The base location — the one thing that
 * differs between a plugin and a theme — is supplied by concrete resolvers
 * through the WordPress function pair appropriate to their context (e.g.
 * `get_theme_file_*` for a theme, `plugin_dir_path()` / `plugins_url()` for a
 * plugin).
 *
 * A theme or plugin binds a single resolver of its chosen direction and asks it
 * for every asset.
 */
abstract class AssetResolver
{
	/**
	 * Returns the absolute filesystem path for a relative asset path, or
	 * the base path itself when given no argument.
	 */
	abstract public function path(string $relative = ''): string;

	/**
	 * Returns the public URL for a relative asset path, or the base URL
	 * itself when given no argument.
	 */
	abstract public function url(string $relative = ''): string;

	/**
	 * Mints an asset from a base-relative path, e.g. `public/js/editor.js`.
	 */
	public function asset(string $relative): Asset
	{
		return new Asset($this->path($relative), $this->url($relative));
	}

	/**
	 * Mints an asset from a discovered file, deriving its base-relative path
	 * from the absolute pathname.
	 *
	 * @throws PathOutsideBaseException If the file lies outside this base.
	 */
	public function fromFile(SplFileInfo $file): Asset
	{
		return $this->asset($this->relativize($file->getPathname()));
	}

	/**
	 * Converts an absolute filesystem path within this base into a
	 * base-relative path.
	 *
	 * @throws PathOutsideBaseException If the path lies outside this base.
	 */
	public function relativize(string $absolute): string
	{
		$base = $this->path();

		if (! str_starts_with($absolute, $base)) {
			// phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- WordPress-free exception; message is an internal path, not browser output.
			throw PathOutsideBaseException::forPath($absolute, $base);
		}

		return ltrim(substr($absolute, strlen($base)), '/');
	}
}
