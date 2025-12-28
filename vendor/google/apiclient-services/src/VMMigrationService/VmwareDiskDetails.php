<?php


namespace Google\Service\VMMigrationService;

class VmwareDiskDetails extends \Google\Model
{
  
  public $diskNumber;
  
  public $label;
  
  public $sizeGb;

  
  public function setDiskNumber($diskNumber)
  {
    $this->diskNumber = $diskNumber;
  }
  
  public function getDiskNumber()
  {
    return $this->diskNumber;
  }
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setSizeGb($sizeGb)
  {
    $this->sizeGb = $sizeGb;
  }
  
  public function getSizeGb()
  {
    return $this->sizeGb;
  }
}


class_alias(VmwareDiskDetails::class, 'Google_Service_VMMigrationService_VmwareDiskDetails');
