<?php


namespace Google\Service\Compute;

class SourceInstanceProperties extends \Google\Collection
{
  
  public const KEY_REVOCATION_ACTION_TYPE_KEY_REVOCATION_ACTION_TYPE_UNSPECIFIED = 'KEY_REVOCATION_ACTION_TYPE_UNSPECIFIED';
  
  public const KEY_REVOCATION_ACTION_TYPE_NONE = 'NONE';
  
  public const KEY_REVOCATION_ACTION_TYPE_STOP = 'STOP';
  protected $collection_key = 'serviceAccounts';
  
  public $canIpForward;
  
  public $deletionProtection;
  
  public $description;
  protected $disksType = SavedAttachedDisk::class;
  protected $disksDataType = 'array';
  protected $guestAcceleratorsType = AcceleratorConfig::class;
  protected $guestAcceleratorsDataType = 'array';
  
  public $keyRevocationActionType;
  
  public $labels;
  
  public $machineType;
  protected $metadataType = Metadata::class;
  protected $metadataDataType = '';
  
  public $minCpuPlatform;
  protected $networkInterfacesType = NetworkInterface::class;
  protected $networkInterfacesDataType = 'array';
  protected $schedulingType = Scheduling::class;
  protected $schedulingDataType = '';
  protected $serviceAccountsType = ServiceAccount::class;
  protected $serviceAccountsDataType = 'array';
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
  
  public function setDeletionProtection($deletionProtection)
  {
    $this->deletionProtection = $deletionProtection;
  }
  
  public function getDeletionProtection()
  {
    return $this->deletionProtection;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisks($disks)
  {
    $this->disks = $disks;
  }
  
  public function getDisks()
  {
    return $this->disks;
  }
  
  public function setGuestAccelerators($guestAccelerators)
  {
    $this->guestAccelerators = $guestAccelerators;
  }
  
  public function getGuestAccelerators()
  {
    return $this->guestAccelerators;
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
  
  public function setNetworkInterfaces($networkInterfaces)
  {
    $this->networkInterfaces = $networkInterfaces;
  }
  
  public function getNetworkInterfaces()
  {
    return $this->networkInterfaces;
  }
  
  public function setScheduling(Scheduling $scheduling)
  {
    $this->scheduling = $scheduling;
  }
  
  public function getScheduling()
  {
    return $this->scheduling;
  }
  
  public function setServiceAccounts($serviceAccounts)
  {
    $this->serviceAccounts = $serviceAccounts;
  }
  
  public function getServiceAccounts()
  {
    return $this->serviceAccounts;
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


class_alias(SourceInstanceProperties::class, 'Google_Service_Compute_SourceInstanceProperties');
