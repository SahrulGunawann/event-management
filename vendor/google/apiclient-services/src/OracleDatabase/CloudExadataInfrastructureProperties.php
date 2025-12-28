<?php


namespace Google\Service\OracleDatabase;

class CloudExadataInfrastructureProperties extends \Google\Collection
{
  
  public const COMPUTE_MODEL_COMPUTE_MODEL_UNSPECIFIED = 'COMPUTE_MODEL_UNSPECIFIED';
  
  public const COMPUTE_MODEL_COMPUTE_MODEL_ECPU = 'COMPUTE_MODEL_ECPU';
  
  public const COMPUTE_MODEL_COMPUTE_MODEL_OCPU = 'COMPUTE_MODEL_OCPU';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PROVISIONING = 'PROVISIONING';
  
  public const STATE_AVAILABLE = 'AVAILABLE';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_TERMINATING = 'TERMINATING';
  
  public const STATE_TERMINATED = 'TERMINATED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_MAINTENANCE_IN_PROGRESS = 'MAINTENANCE_IN_PROGRESS';
  protected $collection_key = 'customerContacts';
  
  public $activatedStorageCount;
  
  public $additionalStorageCount;
  
  public $availableStorageSizeGb;
  
  public $computeCount;
  
  public $computeModel;
  
  public $cpuCount;
  protected $customerContactsType = CustomerContact::class;
  protected $customerContactsDataType = 'array';
  
  public $dataStorageSizeTb;
  
  public $databaseServerType;
  
  public $dbNodeStorageSizeGb;
  
  public $dbServerVersion;
  protected $maintenanceWindowType = MaintenanceWindow::class;
  protected $maintenanceWindowDataType = '';
  
  public $maxCpuCount;
  
  public $maxDataStorageTb;
  
  public $maxDbNodeStorageSizeGb;
  
  public $maxMemoryGb;
  
  public $memorySizeGb;
  
  public $monthlyDbServerVersion;
  
  public $monthlyStorageServerVersion;
  
  public $nextMaintenanceRunId;
  
  public $nextMaintenanceRunTime;
  
  public $nextSecurityMaintenanceRunTime;
  
  public $ociUrl;
  
  public $ocid;
  
  public $shape;
  
  public $state;
  
  public $storageCount;
  
  public $storageServerType;
  
  public $storageServerVersion;
  
  public $totalStorageSizeGb;

  
  public function setActivatedStorageCount($activatedStorageCount)
  {
    $this->activatedStorageCount = $activatedStorageCount;
  }
  
  public function getActivatedStorageCount()
  {
    return $this->activatedStorageCount;
  }
  
  public function setAdditionalStorageCount($additionalStorageCount)
  {
    $this->additionalStorageCount = $additionalStorageCount;
  }
  
  public function getAdditionalStorageCount()
  {
    return $this->additionalStorageCount;
  }
  
  public function setAvailableStorageSizeGb($availableStorageSizeGb)
  {
    $this->availableStorageSizeGb = $availableStorageSizeGb;
  }
  
  public function getAvailableStorageSizeGb()
  {
    return $this->availableStorageSizeGb;
  }
  
  public function setComputeCount($computeCount)
  {
    $this->computeCount = $computeCount;
  }
  
  public function getComputeCount()
  {
    return $this->computeCount;
  }
  
  public function setComputeModel($computeModel)
  {
    $this->computeModel = $computeModel;
  }
  
  public function getComputeModel()
  {
    return $this->computeModel;
  }
  
  public function setCpuCount($cpuCount)
  {
    $this->cpuCount = $cpuCount;
  }
  
  public function getCpuCount()
  {
    return $this->cpuCount;
  }
  
  public function setCustomerContacts($customerContacts)
  {
    $this->customerContacts = $customerContacts;
  }
  
  public function getCustomerContacts()
  {
    return $this->customerContacts;
  }
  public function setDataStorageSizeTb($dataStorageSizeTb)
  {
    $this->dataStorageSizeTb = $dataStorageSizeTb;
  }
  public function getDataStorageSizeTb()
  {
    return $this->dataStorageSizeTb;
  }
  
  public function setDatabaseServerType($databaseServerType)
  {
    $this->databaseServerType = $databaseServerType;
  }
  
  public function getDatabaseServerType()
  {
    return $this->databaseServerType;
  }
  
  public function setDbNodeStorageSizeGb($dbNodeStorageSizeGb)
  {
    $this->dbNodeStorageSizeGb = $dbNodeStorageSizeGb;
  }
  
  public function getDbNodeStorageSizeGb()
  {
    return $this->dbNodeStorageSizeGb;
  }
  
  public function setDbServerVersion($dbServerVersion)
  {
    $this->dbServerVersion = $dbServerVersion;
  }
  
  public function getDbServerVersion()
  {
    return $this->dbServerVersion;
  }
  
  public function setMaintenanceWindow(MaintenanceWindow $maintenanceWindow)
  {
    $this->maintenanceWindow = $maintenanceWindow;
  }
  
  public function getMaintenanceWindow()
  {
    return $this->maintenanceWindow;
  }
  
  public function setMaxCpuCount($maxCpuCount)
  {
    $this->maxCpuCount = $maxCpuCount;
  }
  
  public function getMaxCpuCount()
  {
    return $this->maxCpuCount;
  }
  public function setMaxDataStorageTb($maxDataStorageTb)
  {
    $this->maxDataStorageTb = $maxDataStorageTb;
  }
  public function getMaxDataStorageTb()
  {
    return $this->maxDataStorageTb;
  }
  
  public function setMaxDbNodeStorageSizeGb($maxDbNodeStorageSizeGb)
  {
    $this->maxDbNodeStorageSizeGb = $maxDbNodeStorageSizeGb;
  }
  
  public function getMaxDbNodeStorageSizeGb()
  {
    return $this->maxDbNodeStorageSizeGb;
  }
  
  public function setMaxMemoryGb($maxMemoryGb)
  {
    $this->maxMemoryGb = $maxMemoryGb;
  }
  
  public function getMaxMemoryGb()
  {
    return $this->maxMemoryGb;
  }
  
  public function setMemorySizeGb($memorySizeGb)
  {
    $this->memorySizeGb = $memorySizeGb;
  }
  
  public function getMemorySizeGb()
  {
    return $this->memorySizeGb;
  }
  
  public function setMonthlyDbServerVersion($monthlyDbServerVersion)
  {
    $this->monthlyDbServerVersion = $monthlyDbServerVersion;
  }
  
  public function getMonthlyDbServerVersion()
  {
    return $this->monthlyDbServerVersion;
  }
  
  public function setMonthlyStorageServerVersion($monthlyStorageServerVersion)
  {
    $this->monthlyStorageServerVersion = $monthlyStorageServerVersion;
  }
  
  public function getMonthlyStorageServerVersion()
  {
    return $this->monthlyStorageServerVersion;
  }
  
  public function setNextMaintenanceRunId($nextMaintenanceRunId)
  {
    $this->nextMaintenanceRunId = $nextMaintenanceRunId;
  }
  
  public function getNextMaintenanceRunId()
  {
    return $this->nextMaintenanceRunId;
  }
  
  public function setNextMaintenanceRunTime($nextMaintenanceRunTime)
  {
    $this->nextMaintenanceRunTime = $nextMaintenanceRunTime;
  }
  
  public function getNextMaintenanceRunTime()
  {
    return $this->nextMaintenanceRunTime;
  }
  
  public function setNextSecurityMaintenanceRunTime($nextSecurityMaintenanceRunTime)
  {
    $this->nextSecurityMaintenanceRunTime = $nextSecurityMaintenanceRunTime;
  }
  
  public function getNextSecurityMaintenanceRunTime()
  {
    return $this->nextSecurityMaintenanceRunTime;
  }
  
  public function setOciUrl($ociUrl)
  {
    $this->ociUrl = $ociUrl;
  }
  
  public function getOciUrl()
  {
    return $this->ociUrl;
  }
  
  public function setOcid($ocid)
  {
    $this->ocid = $ocid;
  }
  
  public function getOcid()
  {
    return $this->ocid;
  }
  
  public function setShape($shape)
  {
    $this->shape = $shape;
  }
  
  public function getShape()
  {
    return $this->shape;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStorageCount($storageCount)
  {
    $this->storageCount = $storageCount;
  }
  
  public function getStorageCount()
  {
    return $this->storageCount;
  }
  
  public function setStorageServerType($storageServerType)
  {
    $this->storageServerType = $storageServerType;
  }
  
  public function getStorageServerType()
  {
    return $this->storageServerType;
  }
  
  public function setStorageServerVersion($storageServerVersion)
  {
    $this->storageServerVersion = $storageServerVersion;
  }
  
  public function getStorageServerVersion()
  {
    return $this->storageServerVersion;
  }
  
  public function setTotalStorageSizeGb($totalStorageSizeGb)
  {
    $this->totalStorageSizeGb = $totalStorageSizeGb;
  }
  
  public function getTotalStorageSizeGb()
  {
    return $this->totalStorageSizeGb;
  }
}


class_alias(CloudExadataInfrastructureProperties::class, 'Google_Service_OracleDatabase_CloudExadataInfrastructureProperties');
