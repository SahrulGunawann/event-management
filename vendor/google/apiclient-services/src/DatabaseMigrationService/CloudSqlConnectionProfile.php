<?php


namespace Google\Service\DatabaseMigrationService;

class CloudSqlConnectionProfile extends \Google\Model
{
  
  public $additionalPublicIp;
  
  public $cloudSqlId;
  
  public $privateIp;
  
  public $publicIp;
  protected $settingsType = CloudSqlSettings::class;
  protected $settingsDataType = '';

  
  public function setAdditionalPublicIp($additionalPublicIp)
  {
    $this->additionalPublicIp = $additionalPublicIp;
  }
  
  public function getAdditionalPublicIp()
  {
    return $this->additionalPublicIp;
  }
  
  public function setCloudSqlId($cloudSqlId)
  {
    $this->cloudSqlId = $cloudSqlId;
  }
  
  public function getCloudSqlId()
  {
    return $this->cloudSqlId;
  }
  
  public function setPrivateIp($privateIp)
  {
    $this->privateIp = $privateIp;
  }
  
  public function getPrivateIp()
  {
    return $this->privateIp;
  }
  
  public function setPublicIp($publicIp)
  {
    $this->publicIp = $publicIp;
  }
  
  public function getPublicIp()
  {
    return $this->publicIp;
  }
  
  public function setSettings(CloudSqlSettings $settings)
  {
    $this->settings = $settings;
  }
  
  public function getSettings()
  {
    return $this->settings;
  }
}


class_alias(CloudSqlConnectionProfile::class, 'Google_Service_DatabaseMigrationService_CloudSqlConnectionProfile');
