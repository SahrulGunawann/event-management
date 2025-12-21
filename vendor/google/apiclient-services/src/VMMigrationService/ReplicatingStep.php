<?php


namespace Google\Service\VMMigrationService;

class ReplicatingStep extends \Google\Model
{
  
  public $lastThirtyMinutesAverageBytesPerSecond;
  
  public $lastTwoMinutesAverageBytesPerSecond;
  
  public $replicatedBytes;
  
  public $totalBytes;

  
  public function setLastThirtyMinutesAverageBytesPerSecond($lastThirtyMinutesAverageBytesPerSecond)
  {
    $this->lastThirtyMinutesAverageBytesPerSecond = $lastThirtyMinutesAverageBytesPerSecond;
  }
  
  public function getLastThirtyMinutesAverageBytesPerSecond()
  {
    return $this->lastThirtyMinutesAverageBytesPerSecond;
  }
  
  public function setLastTwoMinutesAverageBytesPerSecond($lastTwoMinutesAverageBytesPerSecond)
  {
    $this->lastTwoMinutesAverageBytesPerSecond = $lastTwoMinutesAverageBytesPerSecond;
  }
  
  public function getLastTwoMinutesAverageBytesPerSecond()
  {
    return $this->lastTwoMinutesAverageBytesPerSecond;
  }
  
  public function setReplicatedBytes($replicatedBytes)
  {
    $this->replicatedBytes = $replicatedBytes;
  }
  
  public function getReplicatedBytes()
  {
    return $this->replicatedBytes;
  }
  
  public function setTotalBytes($totalBytes)
  {
    $this->totalBytes = $totalBytes;
  }
  
  public function getTotalBytes()
  {
    return $this->totalBytes;
  }
}


class_alias(ReplicatingStep::class, 'Google_Service_VMMigrationService_ReplicatingStep');
