<?php

/**
 * Asset exception interface.
 *
 * @author    Justin Tadlock <justintadlock@gmail.com>
 * @copyright Copyright (c) 2026, Justin Tadlock
 * @license   https://www.gnu.org/licenses/gpl-2.0.html GPL-2.0-or-later
 * @link      https://github.com/x3p0-dev/x3p0-asset
 */

declare(strict_types=1);

namespace X3P0\Asset;

use Throwable;

/**
 * Marker interface implemented by every exception this package throws. It lets
 * consumers catch any package-level failure in a single `catch` while each
 * concrete exception still extends the most fitting SPL base class, so code
 * that only cares about the SPL type keeps working too.
 */
interface AssetException extends Throwable
{
}
