<?php


namespace Google\Service\CloudBuild;

class Provenance extends \Google\Model
{
  
  public const ENABLED_ENABLED_UNSPECIFIED = 'ENABLED_UNSPECIFIED';
  
  public const ENABLED_REQUIRED = 'REQUIRED';
  
  public const ENABLED_OPTIMISTIC = 'OPTIMISTIC';
  
  public const ENABLED_DISABLED = 'DISABLED';
  
  public const REGION_REGION_UNSPECIFIED = 'REGION_UNSPECIFIED';
  
  public const REGION_GLOBAL = 'GLOBAL';
  
  public const STORAGE_STORAGE_UNSPECIFIED = 'STORAGE_UNSPECIFIED';
  
  public const STORAGE_PREFER_ARTIFACT_PROJECT = 'PREFER_ARTIFACT_PROJECT';
  
  public const STORAGE_ARTIFACT_PROJECT_ONLY = 'ARTIFACT_PROJECT_ONLY';
  
  public const STORAGE_BUILD_PROJECT_ONLY = 'BUILD_PROJECT_ONLY';
  
  public $enabled;
  
  public $region;
  
  public $storage;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setStorage($storage)
  {
    $this->storage = $storage;
  }
  
  public function getStorage()
  {
    return $this->storage;
  }
}


class_alias(Provenance::class, 'Google_Service_CloudBuild_Provenance');
