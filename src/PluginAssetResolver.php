<?php

/**
 * Plugin asset resolver.
 *
 * @author    Justin Tadlock <justintadlock@gmail.com>
 * @copyright Copyright (c) 2026, Justin Tadlock
 * @license   https://www.gnu.org/licenses/gpl-2.0.html GPL-2.0-or-later
 * @link      https://github.com/x3p0-dev/x3p0-asset
 */

declare(strict_types=1);

namespace X3P0\Asset;

/**
 * Resolves asset paths against a plugin directory, derived from the plugin's
 * main file. Not used by the theme itself; provided so the package reads as
 * location-agnostic and a plugin can bind this resolver instead of a theme one.
 */
final class PluginAssetResolver extends AssetResolver
{
	/**
	 * @param string $file The plugin's main file, typically `__FILE__` from
	 *                      the plugin bootstrap.
	 */
	public function __construct(private readonly string $file)
	{
	}

	/**
	 * @inheritDoc
	 */
	public function path(string $relative = ''): string
	{
		return plugin_dir_path($this->file) . ltrim($relative, '/');
	}

	/**
	 * @inheritDoc
	 */
	public function url(string $relative = ''): string
	{
		return plugins_url(ltrim($relative, '/'), $this->file);
	}
}
