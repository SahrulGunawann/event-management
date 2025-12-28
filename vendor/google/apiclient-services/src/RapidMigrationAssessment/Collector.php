<?php


namespace Google\Service\RapidMigrationAssessment;

class Collector extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_STATE_INITIALIZING = 'STATE_INITIALIZING';
  
  public const STATE_STATE_READY_TO_USE = 'STATE_READY_TO_USE';
  
  public const STATE_STATE_REGISTERED = 'STATE_REGISTERED';
  
  public const STATE_STATE_ACTIVE = 'STATE_ACTIVE';
  
  public const STATE_STATE_PAUSED = 'STATE_PAUSED';
  
  public const STATE_STATE_DELETING = 'STATE_DELETING';
  
  public const STATE_STATE_DECOMMISSIONED = 'STATE_DECOMMISSIONED';
  
  public const STATE_STATE_ERROR = 'STATE_ERROR';
  
  public $bucket;
  
  public $clientVersion;
  
  public $collectionDays;
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  
  public $eulaUri;
  
  public $expectedAssetCount;
  protected $guestOsScanType = GuestOsScan::class;
  protected $guestOsScanDataType = '';
  
  public $labels;
  
  public $name;
  
  public $serviceAccount;
  
  public $state;
  
  public $updateTime;
  protected $vsphereScanType = VSphereScan::class;
  protected $vsphereScanDataType = '';

  
  public function setBucket($bucket)
  {
    $this->bucket = $bucket;
  }
  
  public function getBucket()
  {
    return $this->bucket;
  }
  
  public function setClientVersion($clientVersion)
  {
    $this->clientVersion = $clientVersion;
  }
  
  public function getClientVersion()
  {
    return $this->clientVersion;
  }
  
  public function setCollectionDays($collectionDays)
  {
    $this->collectionDays = $collectionDays;
  }
  
  public function getCollectionDays()
  {
    return $this->collectionDays;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEulaUri($eulaUri)
  {
    $this->eulaUri = $eulaUri;
  }
  
  public function getEulaUri()
  {
    return $this->eulaUri;
  }
  
  public function setExpectedAssetCount($expectedAssetCount)
  {
    $this->expectedAssetCount = $expectedAssetCount;
  }
  
  public function getExpectedAssetCount()
  {
    return $this->expectedAssetCount;
  }
  
  public function setGuestOsScan(GuestOsScan $guestOsScan)
  {
    $this->guestOsScan = $guestOsScan;
  }
  
  public function getGuestOsScan()
  {
    return $this->guestOsScan;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVsphereScan(VSphereScan $vsphereScan)
  {
    $this->vsphereScan = $vsphereScan;
  }
  
  public function getVsphereScan()
  {
    return $this->vsphereScan;
  }
}


class_alias(Collector::class, 'Google_Service_RapidMigrationAssessment_Collector');
