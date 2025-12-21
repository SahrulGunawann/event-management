<?php


namespace Google\Service\Container;

class GcpFilestoreCsiDriverConfig extends \Google\Model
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


class_alias(GcpFilestoreCsiDriverConfig::class, 'Google_Service_Container_GcpFilestoreCsiDriverConfig');
