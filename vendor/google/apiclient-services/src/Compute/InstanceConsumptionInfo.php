<?php


namespace Google\Service\Compute;

class InstanceConsumptionInfo extends \Google\Model
{
  
  public $guestCpus;
  
  public $localSsdGb;
  
  public $memoryMb;
  
  public $minNodeCpus;

  
  public function setGuestCpus($guestCpus)
  {
    $this->guestCpus = $guestCpus;
  }
  
  public function getGuestCpus()
  {
    return $this->guestCpus;
  }
  
  public function setLocalSsdGb($localSsdGb)
  {
    $this->localSsdGb = $localSsdGb;
  }
  
  public function getLocalSsdGb()
  {
    return $this->localSsdGb;
  }
  
  public function setMemoryMb($memoryMb)
  {
    $this->memoryMb = $memoryMb;
  }
  
  public function getMemoryMb()
  {
    return $this->memoryMb;
  }
  
  public function setMinNodeCpus($minNodeCpus)
  {
    $this->minNodeCpus = $minNodeCpus;
  }
  
  public function getMinNodeCpus()
  {
    return $this->minNodeCpus;
  }
}


class_alias(InstanceConsumptionInfo::class, 'Google_Service_Compute_InstanceConsumptionInfo');
