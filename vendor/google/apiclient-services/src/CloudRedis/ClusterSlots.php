<?php


namespace Google\Service\CloudRedis;

class ClusterSlots extends \Google\Model
{
  
  public $endSlotsExclusive;
  
  public $memorySizeGb;
  
  public $replicaCount;
  
  public $startSlotsInclusive;

  
  public function setEndSlotsExclusive($endSlotsExclusive)
  {
    $this->endSlotsExclusive = $endSlotsExclusive;
  }
  
  public function getEndSlotsExclusive()
  {
    return $this->endSlotsExclusive;
  }
  
  public function setMemorySizeGb($memorySizeGb)
  {
    $this->memorySizeGb = $memorySizeGb;
  }
  
  public function getMemorySizeGb()
  {
    return $this->memorySizeGb;
  }
  
  public function setReplicaCount($replicaCount)
  {
    $this->replicaCount = $replicaCount;
  }
  
  public function getReplicaCount()
  {
    return $this->replicaCount;
  }
  
  public function setStartSlotsInclusive($startSlotsInclusive)
  {
    $this->startSlotsInclusive = $startSlotsInclusive;
  }
  
  public function getStartSlotsInclusive()
  {
    return $this->startSlotsInclusive;
  }
}


class_alias(ClusterSlots::class, 'Google_Service_CloudRedis_ClusterSlots');
