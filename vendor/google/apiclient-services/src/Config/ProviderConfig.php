<?php


namespace Google\Service\Config;

class ProviderConfig extends \Google\Model
{
  
  public const SOURCE_TYPE_PROVIDER_SOURCE_UNSPECIFIED = 'PROVIDER_SOURCE_UNSPECIFIED';
  
  public const SOURCE_TYPE_SERVICE_MAINTAINED = 'SERVICE_MAINTAINED';
  
  public $sourceType;

  
  public function setSourceType($sourceType)
  {
    $this->sourceType = $sourceType;
  }
  
  public function getSourceType()
  {
    return $this->sourceType;
  }
}


class_alias(ProviderConfig::class, 'Google_Service_Config_ProviderConfig');
