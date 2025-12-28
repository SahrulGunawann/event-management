<?php


namespace Google\Service\AndroidManagement;

class RemoveEsimParams extends \Google\Model
{
  
  public $iccId;

  
  public function setIccId($iccId)
  {
    $this->iccId = $iccId;
  }
  
  public function getIccId()
  {
    return $this->iccId;
  }
}


class_alias(RemoveEsimParams::class, 'Google_Service_AndroidManagement_RemoveEsimParams');
