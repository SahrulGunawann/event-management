<?php


namespace Google\Service\AIPlatformNotebooks;

class LocalDiskInitializeParams extends \Google\Model
{
  
  public $description;
  
  public $diskName;
  
  public $diskSizeGb;
  
  public $diskType;
  
  public $labels = [];

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDiskName($diskName)
  {
    $this->diskName = $diskName;
  }
  
  public function getDiskName()
  {
    return $this->diskName;
  }
  
  public function setDiskSizeGb($diskSizeGb)
  {
    $this->diskSizeGb = $diskSizeGb;
  }
  
  public function getDiskSizeGb()
  {
    return $this->diskSizeGb;
  }
  
  public function setDiskType($diskType)
  {
    $this->diskType = $diskType;
  }
  
  public function getDiskType()
  {
    return $this->diskType;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
}


class_alias(LocalDiskInitializeParams::class, 'Google_Service_AIPlatformNotebooks_LocalDiskInitializeParams');
