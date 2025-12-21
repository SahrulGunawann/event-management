<?php


namespace Google\Service\StorageBatchOperations;

class Counters extends \Google\Model
{
  
  public $failedObjectCount;
  
  public $succeededObjectCount;
  
  public $totalBytesFound;
  
  public $totalObjectCount;

  
  public function setFailedObjectCount($failedObjectCount)
  {
    $this->failedObjectCount = $failedObjectCount;
  }
  
  public function getFailedObjectCount()
  {
    return $this->failedObjectCount;
  }
  
  public function setSucceededObjectCount($succeededObjectCount)
  {
    $this->succeededObjectCount = $succeededObjectCount;
  }
  
  public function getSucceededObjectCount()
  {
    return $this->succeededObjectCount;
  }
  
  public function setTotalBytesFound($totalBytesFound)
  {
    $this->totalBytesFound = $totalBytesFound;
  }
  
  public function getTotalBytesFound()
  {
    return $this->totalBytesFound;
  }
  
  public function setTotalObjectCount($totalObjectCount)
  {
    $this->totalObjectCount = $totalObjectCount;
  }
  
  public function getTotalObjectCount()
  {
    return $this->totalObjectCount;
  }
}


class_alias(Counters::class, 'Google_Service_StorageBatchOperations_Counters');
