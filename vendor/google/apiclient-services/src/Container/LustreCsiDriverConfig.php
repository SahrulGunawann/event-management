<?php


namespace Google\Service\Container;

class LustreCsiDriverConfig extends \Google\Model
{
  
  public $enableLegacyLustrePort;
  
  public $enabled;

  
  public function setEnableLegacyLustrePort($enableLegacyLustrePort)
  {
    $this->enableLegacyLustrePort = $enableLegacyLustrePort;
  }
  
  public function getEnableLegacyLustrePort()
  {
    return $this->enableLegacyLustrePort;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
}


class_alias(LustreCsiDriverConfig::class, 'Google_Service_Container_LustreCsiDriverConfig');
