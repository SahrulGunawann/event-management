<?php


namespace Google\Service\Baremetalsolution;

class DetachLunRequest extends \Google\Model
{
  
  public $lun;
  
  public $skipReboot;

  
  public function setLun($lun)
  {
    $this->lun = $lun;
  }
  
  public function getLun()
  {
    return $this->lun;
  }
  
  public function setSkipReboot($skipReboot)
  {
    $this->skipReboot = $skipReboot;
  }
  
  public function getSkipReboot()
  {
    return $this->skipReboot;
  }
}


class_alias(DetachLunRequest::class, 'Google_Service_Baremetalsolution_DetachLunRequest');
