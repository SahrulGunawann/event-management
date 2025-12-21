<?php


namespace Google\Service\Baremetalsolution;

class IntakeVlanAttachment extends \Google\Model
{
  
  public $id;
  
  public $pairingKey;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setPairingKey($pairingKey)
  {
    $this->pairingKey = $pairingKey;
  }
  
  public function getPairingKey()
  {
    return $this->pairingKey;
  }
}


class_alias(IntakeVlanAttachment::class, 'Google_Service_Baremetalsolution_IntakeVlanAttachment');
