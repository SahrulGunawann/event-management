<?php


namespace Google\Service\Compute;

class ResourcePolicySnapshotSchedulePolicySnapshotProperties extends \Google\Collection
{
  protected $collection_key = 'storageLocations';
  
  public $chainName;
  
  public $guestFlush;
  
  public $labels;
  
  public $storageLocations;

  
  public function setChainName($chainName)
  {
    $this->chainName = $chainName;
  }
  
  public function getChainName()
  {
    return $this->chainName;
  }
  
  public function setGuestFlush($guestFlush)
  {
    $this->guestFlush = $guestFlush;
  }
  
  public function getGuestFlush()
  {
    return $this->guestFlush;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setStorageLocations($storageLocations)
  {
    $this->storageLocations = $storageLocations;
  }
  
  public function getStorageLocations()
  {
    return $this->storageLocations;
  }
}


class_alias(ResourcePolicySnapshotSchedulePolicySnapshotProperties::class, 'Google_Service_Compute_ResourcePolicySnapshotSchedulePolicySnapshotProperties');
