<?php

namespace App\Services;

use App\Models\SystemSetting;

class SystemSettingService
{
  public const KEY_UPLOAD_MAX_MB = 'upload_max_mb';
  public const KEY_THEME_COLOR = 'theme_color';

  /**
   * @return array<string, string|int>
   */
  public function defaults(): array
  {
    return [
      self::KEY_UPLOAD_MAX_MB => 2,
      self::KEY_THEME_COLOR => 'blue',
    ];
  }

  /**
   * @return array<string, string|int>
   */
  public function allWithDefaults(): array
  {
    $defaults = $this->defaults();

    $stored = SystemSetting::query()
      ->whereIn('key', array_keys($defaults))
      ->pluck('value', 'key')
      ->all();

    $resolved = [];
    foreach ($defaults as $key => $defaultValue) {
      $val = $stored[$key] ?? $defaultValue;
      $resolved[$key] = is_int($defaultValue) ? (int) $val : (string) $val;
    }

    return $resolved;
  }

  public function uploadMaxMb(): int
  {
    $settings = $this->allWithDefaults();
    $rawValue = (int) ($settings[self::KEY_UPLOAD_MAX_MB] ?? 2);

    return max(1, min(20, $rawValue));
  }

  public function uploadMaxKb(): int
  {
    return $this->uploadMaxMb() * 1024;
  }

  public function updateUploadMaxMb(int $value, ?int $updatedBy = null): void
  {
    $safeValue = max(1, min(20, $value));

    SystemSetting::query()->updateOrCreate(
      ['key' => self::KEY_UPLOAD_MAX_MB],
      [
        'value' => (string) $safeValue,
        'updated_by' => $updatedBy,
      ]
    );
  }

  public function updateThemeColor(string $themeColor, ?int $updatedBy = null): void
  {
    SystemSetting::query()->updateOrCreate(
      ['key' => self::KEY_THEME_COLOR],
      [
        'value' => $themeColor,
        'updated_by' => $updatedBy,
      ]
    );
  }
}
