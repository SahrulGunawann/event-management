<?php


namespace Google\Service\MigrationCenterAPI;

class MySqlPlugin extends \Google\Model
{
  
  public $enabled;
  
  public $plugin;
  
  public $version;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setPlugin($plugin)
  {
    $this->plugin = $plugin;
  }
  
  public function getPlugin()
  {
    return $this->plugin;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(MySqlPlugin::class, 'Google_Service_MigrationCenterAPI_MySqlPlugin');
