<?php


namespace Google\Service\AndroidManagement;

class MemoryInfo extends \Google\Model
{
  
  public $totalInternalStorage;
  
  public $totalRam;

  
  public function setTotalInternalStorage($totalInternalStorage)
  {
    $this->totalInternalStorage = $totalInternalStorage;
  }
  
  public function getTotalInternalStorage()
  {
    return $this->totalInternalStorage;
  }
  
  public function setTotalRam($totalRam)
  {
    $this->totalRam = $totalRam;
  }
  
  public function getTotalRam()
  {
    return $this->totalRam;
  }
}


class_alias(MemoryInfo::class, 'Google_Service_AndroidManagement_MemoryInfo');
