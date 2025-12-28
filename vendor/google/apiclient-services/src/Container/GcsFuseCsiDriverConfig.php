<?php


namespace Google\Service\Container;

class GcsFuseCsiDriverConfig extends \Google\Model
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


class_alias(GcsFuseCsiDriverConfig::class, 'Google_Service_Container_GcsFuseCsiDriverConfig');
