<?php


namespace Google\Service\CloudIAP;

class CsmSettings extends \Google\Model
{
  
  public $rctokenAud;

  
  public function setRctokenAud($rctokenAud)
  {
    $this->rctokenAud = $rctokenAud;
  }
  
  public function getRctokenAud()
  {
    return $this->rctokenAud;
  }
}


class_alias(CsmSettings::class, 'Google_Service_CloudIAP_CsmSettings');
