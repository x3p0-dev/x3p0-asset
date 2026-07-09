<?php

/**
 * Asset file.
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
 * Represents a bundled asset file — an image, font, audio file, script, or
 * stylesheet shipped with the plugin or theme. Extends {@see SplFileInfo} so
 * filesystem metadata (existence, size, modification time) is available
 * alongside the public URL.
 *
 * When a build step emits an `.asset.php` file next to the built file — the
 * `@wordpress/scripts` convention — its dependency and version metadata are
 * used automatically. Otherwise there are no dependencies and the version falls
 * back to the file's modification time for cache busting.
 */
final class Asset extends SplFileInfo
{
	/**
	 * Cached result of the data file existence check, resolved on first
	 * access so the file is checked at most once.
	 */
	private ?bool $hasDataFile = null;

	/**
	 * Cached data file contents, loaded on first access.
	 */
	private ?array $data = null;

	/**
	 * @param string $filePath Absolute filesystem path to the file.
	 * @param string $fileUrl  Public URL to the file.
	 */
	public function __construct(string $filePath, private readonly string $fileUrl)
	{
		parent::__construct($filePath);
	}

	/**
	 * Returns the public URL to the file.
	 */
	public function fileUrl(): string
	{
		return $this->fileUrl;
	}

	/**
	 * Returns the absolute filesystem path to the file.
	 */
	public function filePath(): string
	{
		return $this->getPathname();
	}

	/**
	 * Returns the asset's registered dependencies, or none when the file
	 * has no `.asset.php` data file.
	 *
	 * @return array<string>
	 * @throws InvalidAssetDataException If the data file is malformed.
	 */
	public function dependencies(): array
	{
		return $this->data()['dependencies'] ?? [];
	}

	/**
	 * Returns the asset's cache-busting version — the build hash from the
	 * `.asset.php` data file, otherwise the file's modification time.
	 *
	 * @throws InvalidAssetDataException If the data file is malformed.
	 */
	public function version(): string
	{
		return (string) ($this->data()['version'] ?? $this->getMTime());
	}

	/**
	 * Whether the `.asset.php` data file exists.
	 */
	public function hasDataFile(): bool
	{
		return $this->hasDataFile ??= file_exists($this->dataFilePath());
	}

	/**
	 * Returns the `.asset.php` data file contents, or an empty array when
	 * the file does not exist. The result is memoized so the file is
	 * included at most once.
	 *
	 * @throws InvalidAssetDataException If the file does not return an array.
	 */
	private function data(): array
	{
		if (! $this->hasDataFile()) {
			return [];
		}

		if (null !== $this->data) {
			return $this->data;
		}

		$data = include $this->dataFilePath();

		if (! is_array($data)) {
			// phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- WordPress-free exception; message is an internal path, not browser output.
			throw InvalidAssetDataException::forFile($this->dataFilePath());
		}

		return $this->data = $data;
	}

	/**
	 * Returns the absolute path to the `.asset.php` data file (the built
	 * file's name with its extension swapped for `.asset.php`).
	 */
	private function dataFilePath(): string
	{
		return sprintf(
			'%s/%s.asset.php',
			$this->getPath(),
			$this->getBasename('.' . $this->getExtension())
		);
	}
}
