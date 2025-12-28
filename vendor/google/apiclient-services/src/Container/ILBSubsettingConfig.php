<?php


namespace Google\Service\Container;

class ILBSubsettingConfig extends \Google\Model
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


class_alias(ILBSubsettingConfig::class, 'Google_Service_Container_ILBSubsettingConfig');
