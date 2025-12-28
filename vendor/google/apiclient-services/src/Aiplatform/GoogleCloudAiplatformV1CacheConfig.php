<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CacheConfig extends \Google\Model
{
  
  public $disableCache;
  
  public $name;

  
  public function setDisableCache($disableCache)
  {
    $this->disableCache = $disableCache;
  }
  
  public function getDisableCache()
  {
    return $this->disableCache;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudAiplatformV1CacheConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CacheConfig');
