<?php


namespace Google\Service\AdExchangeBuyer;

class TargetingValueRequestPlatformTargeting extends \Google\Collection
{
  protected $collection_key = 'requestPlatforms';
  public $requestPlatforms;

  public function setRequestPlatforms($requestPlatforms)
  {
    $this->requestPlatforms = $requestPlatforms;
  }
  public function getRequestPlatforms()
  {
    return $this->requestPlatforms;
  }
}


class_alias(TargetingValueRequestPlatformTargeting::class, 'Google_Service_AdExchangeBuyer_TargetingValueRequestPlatformTargeting');
