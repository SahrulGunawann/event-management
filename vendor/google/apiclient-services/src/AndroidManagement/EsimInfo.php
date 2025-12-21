<?php


namespace Google\Service\AndroidManagement;

class EsimInfo extends \Google\Model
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


class_alias(EsimInfo::class, 'Google_Service_AndroidManagement_EsimInfo');
