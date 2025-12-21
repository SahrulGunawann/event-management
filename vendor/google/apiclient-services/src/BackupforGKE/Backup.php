<?php


namespace Google\Service\BackupforGKE;

class Backup extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_IN_PROGRESS = 'IN_PROGRESS';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_DELETING = 'DELETING';
  
  public $allNamespaces;
  protected $clusterMetadataType = ClusterMetadata::class;
  protected $clusterMetadataDataType = '';
  
  public $completeTime;
  
  public $configBackupSizeBytes;
  
  public $containsSecrets;
  
  public $containsVolumeData;
  
  public $createTime;
  
  public $deleteLockDays;
  
  public $deleteLockExpireTime;
  
  public $description;
  protected $encryptionKeyType = EncryptionKey::class;
  protected $encryptionKeyDataType = '';
  
  public $etag;
  
  public $labels;
  
  public $manual;
  
  public $name;
  
  public $permissiveMode;
  
  public $podCount;
  
  public $resourceCount;
  
  public $retainDays;
  
  public $retainExpireTime;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  protected $selectedApplicationsType = NamespacedNames::class;
  protected $selectedApplicationsDataType = '';
  protected $selectedNamespaceLabelsType = ResourceLabels::class;
  protected $selectedNamespaceLabelsDataType = '';
  protected $selectedNamespacesType = Namespaces::class;
  protected $selectedNamespacesDataType = '';
  
  public $sizeBytes;
  
  public $state;
  
  public $stateReason;
  protected $troubleshootingInfoType = TroubleshootingInfo::class;
  protected $troubleshootingInfoDataType = '';
  
  public $uid;
  
  public $updateTime;
  
  public $volumeCount;

  
  public function setAllNamespaces($allNamespaces)
  {
    $this->allNamespaces = $allNamespaces;
  }
  
  public function getAllNamespaces()
  {
    return $this->allNamespaces;
  }
  
  public function setClusterMetadata(ClusterMetadata $clusterMetadata)
  {
    $this->clusterMetadata = $clusterMetadata;
  }
  
  public function getClusterMetadata()
  {
    return $this->clusterMetadata;
  }
  
  public function setCompleteTime($completeTime)
  {
    $this->completeTime = $completeTime;
  }
  
  public function getCompleteTime()
  {
    return $this->completeTime;
  }
  
  public function setConfigBackupSizeBytes($configBackupSizeBytes)
  {
    $this->configBackupSizeBytes = $configBackupSizeBytes;
  }
  
  public function getConfigBackupSizeBytes()
  {
    return $this->configBackupSizeBytes;
  }
  
  public function setContainsSecrets($containsSecrets)
  {
    $this->containsSecrets = $containsSecrets;
  }
  
  public function getContainsSecrets()
  {
    return $this->containsSecrets;
  }
  
  public function setContainsVolumeData($containsVolumeData)
  {
    $this->containsVolumeData = $containsVolumeData;
  }
  
  public function getContainsVolumeData()
  {
    return $this->containsVolumeData;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeleteLockDays($deleteLockDays)
  {
    $this->deleteLockDays = $deleteLockDays;
  }
  
  public function getDeleteLockDays()
  {
    return $this->deleteLockDays;
  }
  
  public function setDeleteLockExpireTime($deleteLockExpireTime)
  {
    $this->deleteLockExpireTime = $deleteLockExpireTime;
  }
  
  public function getDeleteLockExpireTime()
  {
    return $this->deleteLockExpireTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEncryptionKey(EncryptionKey $encryptionKey)
  {
    $this->encryptionKey = $encryptionKey;
  }
  
  public function getEncryptionKey()
  {
    return $this->encryptionKey;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setManual($manual)
  {
    $this->manual = $manual;
  }
  
  public function getManual()
  {
    return $this->manual;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPermissiveMode($permissiveMode)
  {
    $this->permissiveMode = $permissiveMode;
  }
  
  public function getPermissiveMode()
  {
    return $this->permissiveMode;
  }
  
  public function setPodCount($podCount)
  {
    $this->podCount = $podCount;
  }
  
  public function getPodCount()
  {
    return $this->podCount;
  }
  
  public function setResourceCount($resourceCount)
  {
    $this->resourceCount = $resourceCount;
  }
  
  public function getResourceCount()
  {
    return $this->resourceCount;
  }
  
  public function setRetainDays($retainDays)
  {
    $this->retainDays = $retainDays;
  }
  
  public function getRetainDays()
  {
    return $this->retainDays;
  }
  
  public function setRetainExpireTime($retainExpireTime)
  {
    $this->retainExpireTime = $retainExpireTime;
  }
  
  public function getRetainExpireTime()
  {
    return $this->retainExpireTime;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setSelectedApplications(NamespacedNames $selectedApplications)
  {
    $this->selectedApplications = $selectedApplications;
  }
  
  public function getSelectedApplications()
  {
    return $this->selectedApplications;
  }
  
  public function setSelectedNamespaceLabels(ResourceLabels $selectedNamespaceLabels)
  {
    $this->selectedNamespaceLabels = $selectedNamespaceLabels;
  }
  
  public function getSelectedNamespaceLabels()
  {
    return $this->selectedNamespaceLabels;
  }
  
  public function setSelectedNamespaces(Namespaces $selectedNamespaces)
  {
    $this->selectedNamespaces = $selectedNamespaces;
  }
  
  public function getSelectedNamespaces()
  {
    return $this->selectedNamespaces;
  }
  
  public function setSizeBytes($sizeBytes)
  {
    $this->sizeBytes = $sizeBytes;
  }
  
  public function getSizeBytes()
  {
    return $this->sizeBytes;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateReason($stateReason)
  {
    $this->stateReason = $stateReason;
  }
  
  public function getStateReason()
  {
    return $this->stateReason;
  }
  
  public function setTroubleshootingInfo(TroubleshootingInfo $troubleshootingInfo)
  {
    $this->troubleshootingInfo = $troubleshootingInfo;
  }
  
  public function getTroubleshootingInfo()
  {
    return $this->troubleshootingInfo;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVolumeCount($volumeCount)
  {
    $this->volumeCount = $volumeCount;
  }
  
  public function getVolumeCount()
  {
    return $this->volumeCount;
  }
}


class_alias(Backup::class, 'Google_Service_BackupforGKE_Backup');
