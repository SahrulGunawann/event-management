<?php


namespace Google\Service\Backupdr;

class DataSourceBackupApplianceApplication extends \Google\Model
{
  
  public $applianceId;
  
  public $applicationId;
  
  public $applicationName;
  
  public $backupAppliance;
  
  public $hostId;
  
  public $hostname;
  
  public $type;

  
  public function setApplianceId($applianceId)
  {
    $this->applianceId = $applianceId;
  }
  
  public function getApplianceId()
  {
    return $this->applianceId;
  }
  
  public function setApplicationId($applicationId)
  {
    $this->applicationId = $applicationId;
  }
  
  public function getApplicationId()
  {
    return $this->applicationId;
  }
  
  public function setApplicationName($applicationName)
  {
    $this->applicationName = $applicationName;
  }
  
  public function getApplicationName()
  {
    return $this->applicationName;
  }
  
  public function setBackupAppliance($backupAppliance)
  {
    $this->backupAppliance = $backupAppliance;
  }
  
  public function getBackupAppliance()
  {
    return $this->backupAppliance;
  }
  
  public function setHostId($hostId)
  {
    $this->hostId = $hostId;
  }
  
  public function getHostId()
  {
    return $this->hostId;
  }
  
  public function setHostname($hostname)
  {
    $this->hostname = $hostname;
  }
  
  public function getHostname()
  {
    return $this->hostname;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(DataSourceBackupApplianceApplication::class, 'Google_Service_Backupdr_DataSourceBackupApplianceApplication');
