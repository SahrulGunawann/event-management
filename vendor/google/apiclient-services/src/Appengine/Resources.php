<?php


namespace Google\Service\Appengine;

class Resources extends \Google\Collection
{
  protected $collection_key = 'volumes';
  
  public $cpu;
  
  public $diskGb;
  
  public $kmsKeyReference;
  
  public $memoryGb;
  protected $volumesType = Volume::class;
  protected $volumesDataType = 'array';

  public function setCpu($cpu)
  {
    $this->cpu = $cpu;
  }
  public function getCpu()
  {
    return $this->cpu;
  }
  public function setDiskGb($diskGb)
  {
    $this->diskGb = $diskGb;
  }
  public function getDiskGb()
  {
    return $this->diskGb;
  }
  
  public function setKmsKeyReference($kmsKeyReference)
  {
    $this->kmsKeyReference = $kmsKeyReference;
  }
  
  public function getKmsKeyReference()
  {
    return $this->kmsKeyReference;
  }
  public function setMemoryGb($memoryGb)
  {
    $this->memoryGb = $memoryGb;
  }
  public function getMemoryGb()
  {
    return $this->memoryGb;
  }
  
  public function setVolumes($volumes)
  {
    $this->volumes = $volumes;
  }
  
  public function getVolumes()
  {
    return $this->volumes;
  }
}


class_alias(Resources::class, 'Google_Service_Appengine_Resources');
