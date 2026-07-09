<?php

/**
 * Invalid asset data exception.
 *
 * @author    Justin Tadlock <justintadlock@gmail.com>
 * @copyright Copyright (c) 2026, Justin Tadlock
 * @license   https://www.gnu.org/licenses/gpl-2.0.html GPL-2.0-or-later
 * @link      https://github.com/x3p0-dev/x3p0-asset
 */

declare(strict_types=1);

namespace X3P0\Asset;

use UnexpectedValueException;

/**
 * Thrown when an `.asset.php` data file exists but does not return an array,
 * signaling a malformed or incomplete build output.
 */
final class InvalidAssetDataException extends UnexpectedValueException implements AssetException
{
	/**
	 * Builds an exception for a data file that returned a non-array value.
	 */
	public static function forFile(string $file): self
	{
		return new self(sprintf(
			'Asset data file "%s" did not return an array.',
			$file
		));
	}
}
