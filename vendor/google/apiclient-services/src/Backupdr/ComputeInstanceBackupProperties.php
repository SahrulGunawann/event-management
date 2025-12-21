<?php


namespace Google\Service\Backupdr;

class ComputeInstanceBackupProperties extends \Google\Collection
{
  
  public const KEY_REVOCATION_ACTION_TYPE_KEY_REVOCATION_ACTION_TYPE_UNSPECIFIED = 'KEY_REVOCATION_ACTION_TYPE_UNSPECIFIED';
  
  public const KEY_REVOCATION_ACTION_TYPE_NONE = 'NONE';
  
  public const KEY_REVOCATION_ACTION_TYPE_STOP = 'STOP';
  protected $collection_key = 'serviceAccount';
  
  public $canIpForward;
  
  public $description;
  protected $diskType = AttachedDisk::class;
  protected $diskDataType = 'array';
  protected $guestAcceleratorType = AcceleratorConfig::class;
  protected $guestAcceleratorDataType = 'array';
  
  public $keyRevocationActionType;
  
  public $labels;
  
  public $machineType;
  protected $metadataType = Metadata::class;
  protected $metadataDataType = '';
  
  public $minCpuPlatform;
  protected $networkInterfaceType = NetworkInterface::class;
  protected $networkInterfaceDataType = 'array';
  protected $schedulingType = Scheduling::class;
  protected $schedulingDataType = '';
  protected $serviceAccountType = ServiceAccount::class;
  protected $serviceAccountDataType = 'array';
  
  public $sourceInstance;
  protected $tagsType = Tags::class;
  protected $tagsDataType = '';

  
  public function setCanIpForward($canIpForward)
  {
    $this->canIpForward = $canIpForward;
  }
  
  public function getCanIpForward()
  {
    return $this->canIpForward;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisk($disk)
  {
    $this->disk = $disk;
  }
  
  public function getDisk()
  {
    return $this->disk;
  }
  
  public function setGuestAccelerator($guestAccelerator)
  {
    $this->guestAccelerator = $guestAccelerator;
  }
  
  public function getGuestAccelerator()
  {
    return $this->guestAccelerator;
  }
  
  public function setKeyRevocationActionType($keyRevocationActionType)
  {
    $this->keyRevocationActionType = $keyRevocationActionType;
  }
  
  public function getKeyRevocationActionType()
  {
    return $this->keyRevocationActionType;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
  }
  
  public function setMetadata(Metadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setMinCpuPlatform($minCpuPlatform)
  {
    $this->minCpuPlatform = $minCpuPlatform;
  }
  
  public function getMinCpuPlatform()
  {
    return $this->minCpuPlatform;
  }
  
  public function setNetworkInterface($networkInterface)
  {
    $this->networkInterface = $networkInterface;
  }
  
  public function getNetworkInterface()
  {
    return $this->networkInterface;
  }
  
  public function setScheduling(Scheduling $scheduling)
  {
    $this->scheduling = $scheduling;
  }
  
  public function getScheduling()
  {
    return $this->scheduling;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setSourceInstance($sourceInstance)
  {
    $this->sourceInstance = $sourceInstance;
  }
  
  public function getSourceInstance()
  {
    return $this->sourceInstance;
  }
  
  public function setTags(Tags $tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
}


class_alias(ComputeInstanceBackupProperties::class, 'Google_Service_Backupdr_ComputeInstanceBackupProperties');
