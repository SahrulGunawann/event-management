<?php


namespace Google\Service\Backupdr;

class ResourceBackupConfig extends \Google\Collection
{
  
  public const TARGET_RESOURCE_TYPE_RESOURCE_TYPE_UNSPECIFIED = 'RESOURCE_TYPE_UNSPECIFIED';
  
  public const TARGET_RESOURCE_TYPE_CLOUD_SQL_INSTANCE = 'CLOUD_SQL_INSTANCE';
  
  public const TARGET_RESOURCE_TYPE_COMPUTE_ENGINE_VM = 'COMPUTE_ENGINE_VM';
  
  public const TARGET_RESOURCE_TYPE_COMPUTE_ENGINE_DISK = 'COMPUTE_ENGINE_DISK';
  
  public const TARGET_RESOURCE_TYPE_COMPUTE_ENGINE_REGIONAL_DISK = 'COMPUTE_ENGINE_REGIONAL_DISK';
  protected $collection_key = 'backupConfigsDetails';
  protected $backupConfigsDetailsType = BackupConfigDetails::class;
  protected $backupConfigsDetailsDataType = 'array';
  
  public $backupConfigured;
  
  public $name;
  
  public $targetResource;
  
  public $targetResourceDisplayName;
  
  public $targetResourceLabels;
  
  public $targetResourceType;
  
  public $uid;
  
  public $vaulted;

  
  public function setBackupConfigsDetails($backupConfigsDetails)
  {
    $this->backupConfigsDetails = $backupConfigsDetails;
  }
  
  public function getBackupConfigsDetails()
  {
    return $this->backupConfigsDetails;
  }
  
  public function setBackupConfigured($backupConfigured)
  {
    $this->backupConfigured = $backupConfigured;
  }
  
  public function getBackupConfigured()
  {
    return $this->backupConfigured;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTargetResource($targetResource)
  {
    $this->targetResource = $targetResource;
  }
  
  public function getTargetResource()
  {
    return $this->targetResource;
  }
  
  public function setTargetResourceDisplayName($targetResourceDisplayName)
  {
    $this->targetResourceDisplayName = $targetResourceDisplayName;
  }
  
  public function getTargetResourceDisplayName()
  {
    return $this->targetResourceDisplayName;
  }
  
  public function setTargetResourceLabels($targetResourceLabels)
  {
    $this->targetResourceLabels = $targetResourceLabels;
  }
  
  public function getTargetResourceLabels()
  {
    return $this->targetResourceLabels;
  }
  
  public function setTargetResourceType($targetResourceType)
  {
    $this->targetResourceType = $targetResourceType;
  }
  
  public function getTargetResourceType()
  {
    return $this->targetResourceType;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setVaulted($vaulted)
  {
    $this->vaulted = $vaulted;
  }
  
  public function getVaulted()
  {
    return $this->vaulted;
  }
}


class_alias(ResourceBackupConfig::class, 'Google_Service_Backupdr_ResourceBackupConfig');
