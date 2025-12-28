<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2BackupDisasterRecovery extends \Google\Collection
{
  protected $collection_key = 'policyOptions';
  
  public $appliance;
  
  public $applications;
  
  public $backupCreateTime;
  
  public $backupTemplate;
  
  public $backupType;
  
  public $host;
  
  public $policies;
  
  public $policyOptions;
  
  public $profile;
  
  public $storagePool;

  
  public function setAppliance($appliance)
  {
    $this->appliance = $appliance;
  }
  
  public function getAppliance()
  {
    return $this->appliance;
  }
  
  public function setApplications($applications)
  {
    $this->applications = $applications;
  }
  
  public function getApplications()
  {
    return $this->applications;
  }
  
  public function setBackupCreateTime($backupCreateTime)
  {
    $this->backupCreateTime = $backupCreateTime;
  }
  
  public function getBackupCreateTime()
  {
    return $this->backupCreateTime;
  }
  
  public function setBackupTemplate($backupTemplate)
  {
    $this->backupTemplate = $backupTemplate;
  }
  
  public function getBackupTemplate()
  {
    return $this->backupTemplate;
  }
  
  public function setBackupType($backupType)
  {
    $this->backupType = $backupType;
  }
  
  public function getBackupType()
  {
    return $this->backupType;
  }
  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setPolicies($policies)
  {
    $this->policies = $policies;
  }
  
  public function getPolicies()
  {
    return $this->policies;
  }
  
  public function setPolicyOptions($policyOptions)
  {
    $this->policyOptions = $policyOptions;
  }
  
  public function getPolicyOptions()
  {
    return $this->policyOptions;
  }
  
  public function setProfile($profile)
  {
    $this->profile = $profile;
  }
  
  public function getProfile()
  {
    return $this->profile;
  }
  
  public function setStoragePool($storagePool)
  {
    $this->storagePool = $storagePool;
  }
  
  public function getStoragePool()
  {
    return $this->storagePool;
  }
}


class_alias(GoogleCloudSecuritycenterV2BackupDisasterRecovery::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2BackupDisasterRecovery');
