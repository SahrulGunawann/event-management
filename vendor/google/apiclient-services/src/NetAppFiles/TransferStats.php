<?php


namespace Google\Service\NetAppFiles;

class TransferStats extends \Google\Model
{
  
  public $lagDuration;
  
  public $lastTransferBytes;
  
  public $lastTransferDuration;
  
  public $lastTransferEndTime;
  
  public $lastTransferError;
  
  public $totalTransferDuration;
  
  public $transferBytes;
  
  public $updateTime;

  
  public function setLagDuration($lagDuration)
  {
    $this->lagDuration = $lagDuration;
  }
  
  public function getLagDuration()
  {
    return $this->lagDuration;
  }
  
  public function setLastTransferBytes($lastTransferBytes)
  {
    $this->lastTransferBytes = $lastTransferBytes;
  }
  
  public function getLastTransferBytes()
  {
    return $this->lastTransferBytes;
  }
  
  public function setLastTransferDuration($lastTransferDuration)
  {
    $this->lastTransferDuration = $lastTransferDuration;
  }
  
  public function getLastTransferDuration()
  {
    return $this->lastTransferDuration;
  }
  
  public function setLastTransferEndTime($lastTransferEndTime)
  {
    $this->lastTransferEndTime = $lastTransferEndTime;
  }
  
  public function getLastTransferEndTime()
  {
    return $this->lastTransferEndTime;
  }
  
  public function setLastTransferError($lastTransferError)
  {
    $this->lastTransferError = $lastTransferError;
  }
  
  public function getLastTransferError()
  {
    return $this->lastTransferError;
  }
  
  public function setTotalTransferDuration($totalTransferDuration)
  {
    $this->totalTransferDuration = $totalTransferDuration;
  }
  
  public function getTotalTransferDuration()
  {
    return $this->totalTransferDuration;
  }
  
  public function setTransferBytes($transferBytes)
  {
    $this->transferBytes = $transferBytes;
  }
  
  public function getTransferBytes()
  {
    return $this->transferBytes;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(TransferStats::class, 'Google_Service_NetAppFiles_TransferStats');
