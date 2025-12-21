<?php


namespace Google\Service\VMMigrationService;

class Disk extends \Google\Model
{
  
  public $lun;
  
  public $name;
  
  public $sizeGb;

  
  public function setLun($lun)
  {
    $this->lun = $lun;
  }
  
  public function getLun()
  {
    return $this->lun;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(Disk::class, 'Google_Service_VMMigrationService_Disk');
