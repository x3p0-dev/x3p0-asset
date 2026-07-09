<?php

/**
 * Path outside base exception.
 *
 * @author    Justin Tadlock <justintadlock@gmail.com>
 * @copyright Copyright (c) 2026, Justin Tadlock
 * @license   https://www.gnu.org/licenses/gpl-2.0.html GPL-2.0-or-later
 * @link      https://github.com/x3p0-dev/x3p0-asset
 */

declare(strict_types=1);

namespace X3P0\Asset;

use InvalidArgumentException;

/**
 * Thrown when an absolute path handed to a resolver does not fall within that
 * resolver's base location, which would otherwise silently produce a corrupt
 * relative path.
 */
final class PathOutsideBaseException extends InvalidArgumentException implements AssetException
{
	/**
	 * Builds an exception for an absolute path that lies outside the given
	 * resolver base.
	 */
	public static function forPath(string $path, string $base): self
	{
		return new self(sprintf(
			'Path "%s" is not within the resolver base "%s".',
			$path,
			$base
		));
	}
}
