<?php


namespace Google\Service\Container;

class LocalNvmeSsdBlockConfig extends \Google\Model
{
  
  public $localSsdCount;

  
  public function setLocalSsdCount($localSsdCount)
  {
    $this->localSsdCount = $localSsdCount;
  }
  
  public function getLocalSsdCount()
  {
    return $this->localSsdCount;
  }
}


class_alias(LocalNvmeSsdBlockConfig::class, 'Google_Service_Container_LocalNvmeSsdBlockConfig');
