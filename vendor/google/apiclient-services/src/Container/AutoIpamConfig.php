<?php


namespace Google\Service\Container;

class AutoIpamConfig extends \Google\Model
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


class_alias(AutoIpamConfig::class, 'Google_Service_Container_AutoIpamConfig');
