<?php


namespace Google\Service\Container;

class AutopilotConfig extends \Google\Model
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


class_alias(AutopilotConfig::class, 'Google_Service_Container_AutopilotConfig');
