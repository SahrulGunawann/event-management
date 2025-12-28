<?php


namespace Google\Service\Container;

class ConfigConnectorConfig extends \Google\Model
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


class_alias(ConfigConnectorConfig::class, 'Google_Service_Container_ConfigConnectorConfig');
