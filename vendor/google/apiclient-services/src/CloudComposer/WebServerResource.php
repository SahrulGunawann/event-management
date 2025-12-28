<?php


namespace Google\Service\CloudComposer;

class WebServerResource extends \Google\Model
{
  
  public $cpu;
  
  public $memoryGb;
  
  public $storageGb;

  
  public function setCpu($cpu)
  {
    $this->cpu = $cpu;
  }
  
  public function getCpu()
  {
    return $this->cpu;
  }
  
  public function setMemoryGb($memoryGb)
  {
    $this->memoryGb = $memoryGb;
  }
  
  public function getMemoryGb()
  {
    return $this->memoryGb;
  }
  
  public function setStorageGb($storageGb)
  {
    $this->storageGb = $storageGb;
  }
  
  public function getStorageGb()
  {
    return $this->storageGb;
  }
}


class_alias(WebServerResource::class, 'Google_Service_CloudComposer_WebServerResource');
