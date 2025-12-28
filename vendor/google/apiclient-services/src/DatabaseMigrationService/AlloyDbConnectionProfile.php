<?php


namespace Google\Service\DatabaseMigrationService;

class AlloyDbConnectionProfile extends \Google\Model
{
  
  public $clusterId;
  protected $settingsType = AlloyDbSettings::class;
  protected $settingsDataType = '';

  
  public function setClusterId($clusterId)
  {
    $this->clusterId = $clusterId;
  }
  
  public function getClusterId()
  {
    return $this->clusterId;
  }
  
  public function setSettings(AlloyDbSettings $settings)
  {
    $this->settings = $settings;
  }
  
  public function getSettings()
  {
    return $this->settings;
  }
}


class_alias(AlloyDbConnectionProfile::class, 'Google_Service_DatabaseMigrationService_AlloyDbConnectionProfile');
