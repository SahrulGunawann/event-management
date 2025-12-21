<?php


namespace Google\Service\DataFusion;

class Version extends \Google\Collection
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_TYPE_PREVIEW = 'TYPE_PREVIEW';
  
  public const TYPE_TYPE_GENERAL_AVAILABILITY = 'TYPE_GENERAL_AVAILABILITY';
  
  public const TYPE_TYPE_DEPRECATED = 'TYPE_DEPRECATED';
  protected $collection_key = 'availableFeatures';
  
  public $availableFeatures;
  
  public $defaultVersion;
  
  public $type;
  
  public $versionNumber;

  
  public function setAvailableFeatures($availableFeatures)
  {
    $this->availableFeatures = $availableFeatures;
  }
  
  public function getAvailableFeatures()
  {
    return $this->availableFeatures;
  }
  
  public function setDefaultVersion($defaultVersion)
  {
    $this->defaultVersion = $defaultVersion;
  }
  
  public function getDefaultVersion()
  {
    return $this->defaultVersion;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setVersionNumber($versionNumber)
  {
    $this->versionNumber = $versionNumber;
  }
  
  public function getVersionNumber()
  {
    return $this->versionNumber;
  }
}


class_alias(Version::class, 'Google_Service_DataFusion_Version');
