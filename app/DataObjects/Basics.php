<?php

declare(strict_types=1);

namespace App\DataObjects;

readonly class Basics
{
  /**
   * @param array<SocialProfile> $profiles
   */
  public function __construct(
    public string   $name = '',
    public string   $label = '',
    public string   $image = '',
    public string   $email = '',
    public string   $phone = '',
    public string   $url = '',
    public string   $summary = '',
    public Location $location = new Location(),
    public array    $profiles = []
  ) {}

  public static function fromArray(array $data): self
  {
    $location = Location::fromArray($data['location'] ?? []);

    $profiles = [];
    if (isset($data['profiles']) && is_array($data['profiles'])) {
      foreach ($data['profiles'] as $profile) {
        $profiles[] = SocialProfile::fromArray($profile);
      }
    }

    return new self(
      $data['name'] ?? '',
      $data['label'] ?? '',
      $data['image'] ?? '',
      $data['email'] ?? '',
      $data['phone'] ?? '',
      $data['url'] ?? '',
      $data['summary'] ?? '',
      $location,
      $profiles
    );
  }
}
