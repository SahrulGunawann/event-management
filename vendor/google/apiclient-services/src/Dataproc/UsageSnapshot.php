<?php


namespace Google\Service\Dataproc;

class UsageSnapshot extends \Google\Model
{
  
  public $acceleratorType;
  
  public $milliAccelerator;
  
  public $milliDcu;
  
  public $milliDcuPremium;
  
  public $shuffleStorageGb;
  
  public $shuffleStorageGbPremium;
  
  public $snapshotTime;

  
  public function setAcceleratorType($acceleratorType)
  {
    $this->acceleratorType = $acceleratorType;
  }
  
  public function getAcceleratorType()
  {
    return $this->acceleratorType;
  }
  
  public function setMilliAccelerator($milliAccelerator)
  {
    $this->milliAccelerator = $milliAccelerator;
  }
  
  public function getMilliAccelerator()
  {
    return $this->milliAccelerator;
  }
  
  public function setMilliDcu($milliDcu)
  {
    $this->milliDcu = $milliDcu;
  }
  
  public function getMilliDcu()
  {
    return $this->milliDcu;
  }
  
  public function setMilliDcuPremium($milliDcuPremium)
  {
    $this->milliDcuPremium = $milliDcuPremium;
  }
  
  public function getMilliDcuPremium()
  {
    return $this->milliDcuPremium;
  }
  
  public function setShuffleStorageGb($shuffleStorageGb)
  {
    $this->shuffleStorageGb = $shuffleStorageGb;
  }
  
  public function getShuffleStorageGb()
  {
    return $this->shuffleStorageGb;
  }
  
  public function setShuffleStorageGbPremium($shuffleStorageGbPremium)
  {
    $this->shuffleStorageGbPremium = $shuffleStorageGbPremium;
  }
  
  public function getShuffleStorageGbPremium()
  {
    return $this->shuffleStorageGbPremium;
  }
  
  public function setSnapshotTime($snapshotTime)
  {
    $this->snapshotTime = $snapshotTime;
  }
  
  public function getSnapshotTime()
  {
    return $this->snapshotTime;
  }
}


class_alias(UsageSnapshot::class, 'Google_Service_Dataproc_UsageSnapshot');
