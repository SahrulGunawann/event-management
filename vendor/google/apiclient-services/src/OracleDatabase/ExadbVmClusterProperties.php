<?php


namespace Google\Service\OracleDatabase;

class ExadbVmClusterProperties extends \Google\Collection
{
  
  public const LICENSE_MODEL_LICENSE_MODEL_UNSPECIFIED = 'LICENSE_MODEL_UNSPECIFIED';
  
  public const LICENSE_MODEL_LICENSE_INCLUDED = 'LICENSE_INCLUDED';
  
  public const LICENSE_MODEL_BRING_YOUR_OWN_LICENSE = 'BRING_YOUR_OWN_LICENSE';
  
  public const LIFECYCLE_STATE_EXADB_VM_CLUSTER_LIFECYCLE_STATE_UNSPECIFIED = 'EXADB_VM_CLUSTER_LIFECYCLE_STATE_UNSPECIFIED';
  
  public const LIFECYCLE_STATE_PROVISIONING = 'PROVISIONING';
  
  public const LIFECYCLE_STATE_AVAILABLE = 'AVAILABLE';
  
  public const LIFECYCLE_STATE_UPDATING = 'UPDATING';
  
  public const LIFECYCLE_STATE_TERMINATING = 'TERMINATING';
  
  public const LIFECYCLE_STATE_TERMINATED = 'TERMINATED';
  
  public const LIFECYCLE_STATE_FAILED = 'FAILED';
  
  public const LIFECYCLE_STATE_MAINTENANCE_IN_PROGRESS = 'MAINTENANCE_IN_PROGRESS';
  
  public const SHAPE_ATTRIBUTE_SHAPE_ATTRIBUTE_UNSPECIFIED = 'SHAPE_ATTRIBUTE_UNSPECIFIED';
  
  public const SHAPE_ATTRIBUTE_SMART_STORAGE = 'SMART_STORAGE';
  
  public const SHAPE_ATTRIBUTE_BLOCK_STORAGE = 'BLOCK_STORAGE';
  protected $collection_key = 'sshPublicKeys';
  
  public $additionalEcpuCountPerNode;
  
  public $clusterName;
  protected $dataCollectionOptionsType = DataCollectionOptionsCommon::class;
  protected $dataCollectionOptionsDataType = '';
  
  public $enabledEcpuCountPerNode;
  
  public $exascaleDbStorageVault;
  
  public $giVersion;
  
  public $gridImageId;
  
  public $hostname;
  
  public $hostnamePrefix;
  
  public $licenseModel;
  
  public $lifecycleState;
  
  public $memorySizeGb;
  
  public $nodeCount;
  
  public $ociUri;
  
  public $scanListenerPortTcp;
  
  public $shapeAttribute;
  
  public $sshPublicKeys;
  protected $timeZoneType = TimeZone::class;
  protected $timeZoneDataType = '';
  protected $vmFileSystemStorageType = ExadbVmClusterStorageDetails::class;
  protected $vmFileSystemStorageDataType = '';

  
  public function setAdditionalEcpuCountPerNode($additionalEcpuCountPerNode)
  {
    $this->additionalEcpuCountPerNode = $additionalEcpuCountPerNode;
  }
  
  public function getAdditionalEcpuCountPerNode()
  {
    return $this->additionalEcpuCountPerNode;
  }
  
  public function setClusterName($clusterName)
  {
    $this->clusterName = $clusterName;
  }
  
  public function getClusterName()
  {
    return $this->clusterName;
  }
  
  public function setDataCollectionOptions(DataCollectionOptionsCommon $dataCollectionOptions)
  {
    $this->dataCollectionOptions = $dataCollectionOptions;
  }
  
  public function getDataCollectionOptions()
  {
    return $this->dataCollectionOptions;
  }
  
  public function setEnabledEcpuCountPerNode($enabledEcpuCountPerNode)
  {
    $this->enabledEcpuCountPerNode = $enabledEcpuCountPerNode;
  }
  
  public function getEnabledEcpuCountPerNode()
  {
    return $this->enabledEcpuCountPerNode;
  }
  
  public function setExascaleDbStorageVault($exascaleDbStorageVault)
  {
    $this->exascaleDbStorageVault = $exascaleDbStorageVault;
  }
  
  public function getExascaleDbStorageVault()
  {
    return $this->exascaleDbStorageVault;
  }
  
  public function setGiVersion($giVersion)
  {
    $this->giVersion = $giVersion;
  }
  
  public function getGiVersion()
  {
    return $this->giVersion;
  }
  
  public function setGridImageId($gridImageId)
  {
    $this->gridImageId = $gridImageId;
  }
  
  public function getGridImageId()
  {
    return $this->gridImageId;
  }
  
  public function setHostname($hostname)
  {
    $this->hostname = $hostname;
  }
  
  public function getHostname()
  {
    return $this->hostname;
  }
  
  public function setHostnamePrefix($hostnamePrefix)
  {
    $this->hostnamePrefix = $hostnamePrefix;
  }
  
  public function getHostnamePrefix()
  {
    return $this->hostnamePrefix;
  }
  
  public function setLicenseModel($licenseModel)
  {
    $this->licenseModel = $licenseModel;
  }
  
  public function getLicenseModel()
  {
    return $this->licenseModel;
  }
  
  public function setLifecycleState($lifecycleState)
  {
    $this->lifecycleState = $lifecycleState;
  }
  
  public function getLifecycleState()
  {
    return $this->lifecycleState;
  }
  
  public function setMemorySizeGb($memorySizeGb)
  {
    $this->memorySizeGb = $memorySizeGb;
  }
  
  public function getMemorySizeGb()
  {
    return $this->memorySizeGb;
  }
  
  public function setNodeCount($nodeCount)
  {
    $this->nodeCount = $nodeCount;
  }
  
  public function getNodeCount()
  {
    return $this->nodeCount;
  }
  
  public function setOciUri($ociUri)
  {
    $this->ociUri = $ociUri;
  }
  
  public function getOciUri()
  {
    return $this->ociUri;
  }
  
  public function setScanListenerPortTcp($scanListenerPortTcp)
  {
    $this->scanListenerPortTcp = $scanListenerPortTcp;
  }
  
  public function getScanListenerPortTcp()
  {
    return $this->scanListenerPortTcp;
  }
  
  public function setShapeAttribute($shapeAttribute)
  {
    $this->shapeAttribute = $shapeAttribute;
  }
  
  public function getShapeAttribute()
  {
    return $this->shapeAttribute;
  }
  
  public function setSshPublicKeys($sshPublicKeys)
  {
    $this->sshPublicKeys = $sshPublicKeys;
  }
  
  public function getSshPublicKeys()
  {
    return $this->sshPublicKeys;
  }
  
  public function setTimeZone(TimeZone $timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
  
  public function setVmFileSystemStorage(ExadbVmClusterStorageDetails $vmFileSystemStorage)
  {
    $this->vmFileSystemStorage = $vmFileSystemStorage;
  }
  
  public function getVmFileSystemStorage()
  {
    return $this->vmFileSystemStorage;
  }
}


class_alias(ExadbVmClusterProperties::class, 'Google_Service_OracleDatabase_ExadbVmClusterProperties');
