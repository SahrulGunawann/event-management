<?php


namespace Google\Service\Container;

class DnsCacheConfig extends \Google\Model
{
  
  public $enabled;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
}


class_alias(DnsCacheConfig::class, 'Google_Service_Container_DnsCacheConfig');
