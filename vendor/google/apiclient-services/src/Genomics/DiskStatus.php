<?php


namespace Google\Service\Genomics;

class DiskStatus extends \Google\Model
{
  
  public $freeSpaceBytes;
  
  public $totalSpaceBytes;

  
  public function setFreeSpaceBytes($freeSpaceBytes)
  {
    $this->freeSpaceBytes = $freeSpaceBytes;
  }
  
  public function getFreeSpaceBytes()
  {
    return $this->freeSpaceBytes;
  }
  
  public function setTotalSpaceBytes($totalSpaceBytes)
  {
    $this->totalSpaceBytes = $totalSpaceBytes;
  }
  
  public function getTotalSpaceBytes()
  {
    return $this->totalSpaceBytes;
  }
}


class_alias(DiskStatus::class, 'Google_Service_Genomics_DiskStatus');
