<?php


namespace Google\Service\Backupdr;

class BackupApplianceBackupConfig extends \Google\Model
{
  
  public $applicationName;
  
  public $backupApplianceId;
  
  public $backupApplianceName;
  
  public $hostName;
  
  public $slaId;
  
  public $slpName;
  
  public $sltName;

  
  public function setApplicationName($applicationName)
  {
    $this->applicationName = $applicationName;
  }
  
  public function getApplicationName()
  {
    return $this->applicationName;
  }
  
  public function setBackupApplianceId($backupApplianceId)
  {
    $this->backupApplianceId = $backupApplianceId;
  }
  
  public function getBackupApplianceId()
  {
    return $this->backupApplianceId;
  }
  
  public function setBackupApplianceName($backupApplianceName)
  {
    $this->backupApplianceName = $backupApplianceName;
  }
  
  public function getBackupApplianceName()
  {
    return $this->backupApplianceName;
  }
  
  public function setHostName($hostName)
  {
    $this->hostName = $hostName;
  }
  
  public function getHostName()
  {
    return $this->hostName;
  }
  
  public function setSlaId($slaId)
  {
    $this->slaId = $slaId;
  }
  
  public function getSlaId()
  {
    return $this->slaId;
  }
  
  public function setSlpName($slpName)
  {
    $this->slpName = $slpName;
  }
  
  public function getSlpName()
  {
    return $this->slpName;
  }
  
  public function setSltName($sltName)
  {
    $this->sltName = $sltName;
  }
  
  public function getSltName()
  {
    return $this->sltName;
  }
}


class_alias(BackupApplianceBackupConfig::class, 'Google_Service_Backupdr_BackupApplianceBackupConfig');
