<?php


namespace Google\Service\Container;

class StatefulHAConfig extends \Google\Model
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


class_alias(StatefulHAConfig::class, 'Google_Service_Container_StatefulHAConfig');
