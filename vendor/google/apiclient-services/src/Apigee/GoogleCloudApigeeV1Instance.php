<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1Instance extends \Google\Collection
{
  
  public const PEERING_CIDR_RANGE_CIDR_RANGE_UNSPECIFIED = 'CIDR_RANGE_UNSPECIFIED';
  
  public const PEERING_CIDR_RANGE_SLASH_16 = 'SLASH_16';
  
  public const PEERING_CIDR_RANGE_SLASH_17 = 'SLASH_17';
  
  public const PEERING_CIDR_RANGE_SLASH_18 = 'SLASH_18';
  
  public const PEERING_CIDR_RANGE_SLASH_19 = 'SLASH_19';
  
  public const PEERING_CIDR_RANGE_SLASH_20 = 'SLASH_20';
  
  public const PEERING_CIDR_RANGE_SLASH_22 = 'SLASH_22';
  
  public const PEERING_CIDR_RANGE_SLASH_23 = 'SLASH_23';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_UPDATING = 'UPDATING';
  protected $collection_key = 'consumerAcceptList';
  protected $accessLoggingConfigType = GoogleCloudApigeeV1AccessLoggingConfig::class;
  protected $accessLoggingConfigDataType = '';
  
  public $consumerAcceptList;
  
  public $createdAt;
  
  public $description;
  
  public $diskEncryptionKeyName;
  
  public $displayName;
  
  public $host;
  
  public $ipRange;
  
  public $isVersionLocked;
  
  public $lastModifiedAt;
  
  public $location;
  protected $maintenanceUpdatePolicyType = GoogleCloudApigeeV1MaintenanceUpdatePolicy::class;
  protected $maintenanceUpdatePolicyDataType = '';
  
  public $name;
  
  public $peeringCidrRange;
  
  public $port;
  
  public $runtimeVersion;
  protected $scheduledMaintenanceType = GoogleCloudApigeeV1ScheduledMaintenance::class;
  protected $scheduledMaintenanceDataType = '';
  
  public $serviceAttachment;
  
  public $state;

  
  public function setAccessLoggingConfig(GoogleCloudApigeeV1AccessLoggingConfig $accessLoggingConfig)
  {
    $this->accessLoggingConfig = $accessLoggingConfig;
  }
  
  public function getAccessLoggingConfig()
  {
    return $this->accessLoggingConfig;
  }
  
  public function setConsumerAcceptList($consumerAcceptList)
  {
    $this->consumerAcceptList = $consumerAcceptList;
  }
  
  public function getConsumerAcceptList()
  {
    return $this->consumerAcceptList;
  }
  
  public function setCreatedAt($createdAt)
  {
    $this->createdAt = $createdAt;
  }
  
  public function getCreatedAt()
  {
    return $this->createdAt;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDiskEncryptionKeyName($diskEncryptionKeyName)
  {
    $this->diskEncryptionKeyName = $diskEncryptionKeyName;
  }
  
  public function getDiskEncryptionKeyName()
  {
    return $this->diskEncryptionKeyName;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setIpRange($ipRange)
  {
    $this->ipRange = $ipRange;
  }
  
  public function getIpRange()
  {
    return $this->ipRange;
  }
  
  public function setIsVersionLocked($isVersionLocked)
  {
    $this->isVersionLocked = $isVersionLocked;
  }
  
  public function getIsVersionLocked()
  {
    return $this->isVersionLocked;
  }
  
  public function setLastModifiedAt($lastModifiedAt)
  {
    $this->lastModifiedAt = $lastModifiedAt;
  }
  
  public function getLastModifiedAt()
  {
    return $this->lastModifiedAt;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setMaintenanceUpdatePolicy(GoogleCloudApigeeV1MaintenanceUpdatePolicy $maintenanceUpdatePolicy)
  {
    $this->maintenanceUpdatePolicy = $maintenanceUpdatePolicy;
  }
  
  public function getMaintenanceUpdatePolicy()
  {
    return $this->maintenanceUpdatePolicy;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPeeringCidrRange($peeringCidrRange)
  {
    $this->peeringCidrRange = $peeringCidrRange;
  }
  
  public function getPeeringCidrRange()
  {
    return $this->peeringCidrRange;
  }
  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
  }
  
  public function setRuntimeVersion($runtimeVersion)
  {
    $this->runtimeVersion = $runtimeVersion;
  }
  
  public function getRuntimeVersion()
  {
    return $this->runtimeVersion;
  }
  
  public function setScheduledMaintenance(GoogleCloudApigeeV1ScheduledMaintenance $scheduledMaintenance)
  {
    $this->scheduledMaintenance = $scheduledMaintenance;
  }
  
  public function getScheduledMaintenance()
  {
    return $this->scheduledMaintenance;
  }
  
  public function setServiceAttachment($serviceAttachment)
  {
    $this->serviceAttachment = $serviceAttachment;
  }
  
  public function getServiceAttachment()
  {
    return $this->serviceAttachment;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleCloudApigeeV1Instance::class, 'Google_Service_Apigee_GoogleCloudApigeeV1Instance');
