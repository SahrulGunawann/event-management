<?php


namespace Google\Service\CloudAlloyDBAdmin;

class StorageDatabasecenterPartnerapiV1mainDatabaseResourceMetadata extends \Google\Collection
{
  public const CURRENT_STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const CURRENT_STATE_HEALTHY = 'HEALTHY';
  
  public const CURRENT_STATE_UNHEALTHY = 'UNHEALTHY';
  
  public const CURRENT_STATE_SUSPENDED = 'SUSPENDED';
  
  public const CURRENT_STATE_DELETED = 'DELETED';
  
  public const CURRENT_STATE_STATE_OTHER = 'STATE_OTHER';
  
  public const EDITION_EDITION_UNSPECIFIED = 'EDITION_UNSPECIFIED';
  
  public const EDITION_EDITION_ENTERPRISE = 'EDITION_ENTERPRISE';
  
  public const EDITION_EDITION_ENTERPRISE_PLUS = 'EDITION_ENTERPRISE_PLUS';
  
  public const EDITION_EDITION_STANDARD = 'EDITION_STANDARD';
  public const EXPECTED_STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const EXPECTED_STATE_HEALTHY = 'HEALTHY';
  
  public const EXPECTED_STATE_UNHEALTHY = 'UNHEALTHY';
  
  public const EXPECTED_STATE_SUSPENDED = 'SUSPENDED';
  
  public const EXPECTED_STATE_DELETED = 'DELETED';
  
  public const EXPECTED_STATE_STATE_OTHER = 'STATE_OTHER';
  
  public const INSTANCE_TYPE_INSTANCE_TYPE_UNSPECIFIED = 'INSTANCE_TYPE_UNSPECIFIED';
  
  public const INSTANCE_TYPE_SUB_RESOURCE_TYPE_UNSPECIFIED = 'SUB_RESOURCE_TYPE_UNSPECIFIED';
  
  public const INSTANCE_TYPE_PRIMARY = 'PRIMARY';
  
  public const INSTANCE_TYPE_SECONDARY = 'SECONDARY';
  
  public const INSTANCE_TYPE_READ_REPLICA = 'READ_REPLICA';
  
  public const INSTANCE_TYPE_OTHER = 'OTHER';
  
  public const INSTANCE_TYPE_SUB_RESOURCE_TYPE_PRIMARY = 'SUB_RESOURCE_TYPE_PRIMARY';
  
  public const INSTANCE_TYPE_SUB_RESOURCE_TYPE_SECONDARY = 'SUB_RESOURCE_TYPE_SECONDARY';
  
  public const INSTANCE_TYPE_SUB_RESOURCE_TYPE_READ_REPLICA = 'SUB_RESOURCE_TYPE_READ_REPLICA';
  
  public const INSTANCE_TYPE_SUB_RESOURCE_TYPE_EXTERNAL_PRIMARY = 'SUB_RESOURCE_TYPE_EXTERNAL_PRIMARY';
  
  public const INSTANCE_TYPE_SUB_RESOURCE_TYPE_OTHER = 'SUB_RESOURCE_TYPE_OTHER';
  
  public const SUSPENSION_REASON_SUSPENSION_REASON_UNSPECIFIED = 'SUSPENSION_REASON_UNSPECIFIED';
  
  public const SUSPENSION_REASON_WIPEOUT_HIDE_EVENT = 'WIPEOUT_HIDE_EVENT';
  
  public const SUSPENSION_REASON_WIPEOUT_PURGE_EVENT = 'WIPEOUT_PURGE_EVENT';
  
  public const SUSPENSION_REASON_BILLING_DISABLED = 'BILLING_DISABLED';
  
  public const SUSPENSION_REASON_ABUSER_DETECTED = 'ABUSER_DETECTED';
  
  public const SUSPENSION_REASON_ENCRYPTION_KEY_INACCESSIBLE = 'ENCRYPTION_KEY_INACCESSIBLE';
  
  public const SUSPENSION_REASON_REPLICATED_CLUSTER_ENCRYPTION_KEY_INACCESSIBLE = 'REPLICATED_CLUSTER_ENCRYPTION_KEY_INACCESSIBLE';
  protected $collection_key = 'entitlements';
  protected $availabilityConfigurationType = StorageDatabasecenterPartnerapiV1mainAvailabilityConfiguration::class;
  protected $availabilityConfigurationDataType = '';
  protected $backupConfigurationType = StorageDatabasecenterPartnerapiV1mainBackupConfiguration::class;
  protected $backupConfigurationDataType = '';
  protected $backupRunType = StorageDatabasecenterPartnerapiV1mainBackupRun::class;
  protected $backupRunDataType = '';
  protected $backupdrConfigurationType = StorageDatabasecenterPartnerapiV1mainBackupDRConfiguration::class;
  protected $backupdrConfigurationDataType = '';
  
  public $creationTime;
  
  public $currentState;
  protected $customMetadataType = StorageDatabasecenterPartnerapiV1mainCustomMetadataData::class;
  protected $customMetadataDataType = '';
  
  public $edition;
  protected $entitlementsType = StorageDatabasecenterPartnerapiV1mainEntitlement::class;
  protected $entitlementsDataType = 'array';
  
  public $expectedState;
  protected $gcbdrConfigurationType = StorageDatabasecenterPartnerapiV1mainGCBDRConfiguration::class;
  protected $gcbdrConfigurationDataType = '';
  protected $idType = StorageDatabasecenterPartnerapiV1mainDatabaseResourceId::class;
  protected $idDataType = '';
  
  public $instanceType;
  
  public $isDeletionProtectionEnabled;
  
  public $location;
  protected $machineConfigurationType = StorageDatabasecenterPartnerapiV1mainMachineConfiguration::class;
  protected $machineConfigurationDataType = '';
  protected $maintenanceInfoType = StorageDatabasecenterPartnerapiV1mainResourceMaintenanceInfo::class;
  protected $maintenanceInfoDataType = '';
  protected $primaryResourceIdType = StorageDatabasecenterPartnerapiV1mainDatabaseResourceId::class;
  protected $primaryResourceIdDataType = '';
  
  public $primaryResourceLocation;
  protected $productType = StorageDatabasecenterProtoCommonProduct::class;
  protected $productDataType = '';
  
  public $resourceContainer;
  
  public $resourceName;
  
  public $suspensionReason;
  protected $tagsSetType = StorageDatabasecenterPartnerapiV1mainTags::class;
  protected $tagsSetDataType = '';
  
  public $updationTime;
  protected $userLabelSetType = StorageDatabasecenterPartnerapiV1mainUserLabels::class;
  protected $userLabelSetDataType = '';
  
  public $zone;

  
  public function setAvailabilityConfiguration(StorageDatabasecenterPartnerapiV1mainAvailabilityConfiguration $availabilityConfiguration)
  {
    $this->availabilityConfiguration = $availabilityConfiguration;
  }
  
  public function getAvailabilityConfiguration()
  {
    return $this->availabilityConfiguration;
  }
  
  public function setBackupConfiguration(StorageDatabasecenterPartnerapiV1mainBackupConfiguration $backupConfiguration)
  {
    $this->backupConfiguration = $backupConfiguration;
  }
  
  public function getBackupConfiguration()
  {
    return $this->backupConfiguration;
  }
  
  public function setBackupRun(StorageDatabasecenterPartnerapiV1mainBackupRun $backupRun)
  {
    $this->backupRun = $backupRun;
  }
  
  public function getBackupRun()
  {
    return $this->backupRun;
  }
  
  public function setBackupdrConfiguration(StorageDatabasecenterPartnerapiV1mainBackupDRConfiguration $backupdrConfiguration)
  {
    $this->backupdrConfiguration = $backupdrConfiguration;
  }
  
  public function getBackupdrConfiguration()
  {
    return $this->backupdrConfiguration;
  }
  
  public function setCreationTime($creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setCurrentState($currentState)
  {
    $this->currentState = $currentState;
  }
  
  public function getCurrentState()
  {
    return $this->currentState;
  }
  
  public function setCustomMetadata(StorageDatabasecenterPartnerapiV1mainCustomMetadataData $customMetadata)
  {
    $this->customMetadata = $customMetadata;
  }
  
  public function getCustomMetadata()
  {
    return $this->customMetadata;
  }
  
  public function setEdition($edition)
  {
    $this->edition = $edition;
  }
  
  public function getEdition()
  {
    return $this->edition;
  }
  
  public function setEntitlements($entitlements)
  {
    $this->entitlements = $entitlements;
  }
  
  public function getEntitlements()
  {
    return $this->entitlements;
  }
  
  public function setExpectedState($expectedState)
  {
    $this->expectedState = $expectedState;
  }
  
  public function getExpectedState()
  {
    return $this->expectedState;
  }
  
  public function setGcbdrConfiguration(StorageDatabasecenterPartnerapiV1mainGCBDRConfiguration $gcbdrConfiguration)
  {
    $this->gcbdrConfiguration = $gcbdrConfiguration;
  }
  
  public function getGcbdrConfiguration()
  {
    return $this->gcbdrConfiguration;
  }
  
  public function setId(StorageDatabasecenterPartnerapiV1mainDatabaseResourceId $id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInstanceType($instanceType)
  {
    $this->instanceType = $instanceType;
  }
  
  public function getInstanceType()
  {
    return $this->instanceType;
  }
  
  public function setIsDeletionProtectionEnabled($isDeletionProtectionEnabled)
  {
    $this->isDeletionProtectionEnabled = $isDeletionProtectionEnabled;
  }
  
  public function getIsDeletionProtectionEnabled()
  {
    return $this->isDeletionProtectionEnabled;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setMachineConfiguration(StorageDatabasecenterPartnerapiV1mainMachineConfiguration $machineConfiguration)
  {
    $this->machineConfiguration = $machineConfiguration;
  }
  
  public function getMachineConfiguration()
  {
    return $this->machineConfiguration;
  }
  
  public function setMaintenanceInfo(StorageDatabasecenterPartnerapiV1mainResourceMaintenanceInfo $maintenanceInfo)
  {
    $this->maintenanceInfo = $maintenanceInfo;
  }
  
  public function getMaintenanceInfo()
  {
    return $this->maintenanceInfo;
  }
  
  public function setPrimaryResourceId(StorageDatabasecenterPartnerapiV1mainDatabaseResourceId $primaryResourceId)
  {
    $this->primaryResourceId = $primaryResourceId;
  }
  
  public function getPrimaryResourceId()
  {
    return $this->primaryResourceId;
  }
  
  public function setPrimaryResourceLocation($primaryResourceLocation)
  {
    $this->primaryResourceLocation = $primaryResourceLocation;
  }
  
  public function getPrimaryResourceLocation()
  {
    return $this->primaryResourceLocation;
  }
  
  public function setProduct(StorageDatabasecenterProtoCommonProduct $product)
  {
    $this->product = $product;
  }
  
  public function getProduct()
  {
    return $this->product;
  }
  
  public function setResourceContainer($resourceContainer)
  {
    $this->resourceContainer = $resourceContainer;
  }
  
  public function getResourceContainer()
  {
    return $this->resourceContainer;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setSuspensionReason($suspensionReason)
  {
    $this->suspensionReason = $suspensionReason;
  }
  
  public function getSuspensionReason()
  {
    return $this->suspensionReason;
  }
  
  public function setTagsSet(StorageDatabasecenterPartnerapiV1mainTags $tagsSet)
  {
    $this->tagsSet = $tagsSet;
  }
  
  public function getTagsSet()
  {
    return $this->tagsSet;
  }
  
  public function setUpdationTime($updationTime)
  {
    $this->updationTime = $updationTime;
  }
  
  public function getUpdationTime()
  {
    return $this->updationTime;
  }
  
  public function setUserLabelSet(StorageDatabasecenterPartnerapiV1mainUserLabels $userLabelSet)
  {
    $this->userLabelSet = $userLabelSet;
  }
  
  public function getUserLabelSet()
  {
    return $this->userLabelSet;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(StorageDatabasecenterPartnerapiV1mainDatabaseResourceMetadata::class, 'Google_Service_CloudAlloyDBAdmin_StorageDatabasecenterPartnerapiV1mainDatabaseResourceMetadata');
