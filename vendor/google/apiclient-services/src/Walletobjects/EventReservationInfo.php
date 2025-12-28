<?php


namespace Google\Service\Walletobjects;

class EventReservationInfo extends \Google\Model
{
  
  public $confirmationCode;
  
  public $kind;

  
  public function setConfirmationCode($confirmationCode)
  {
    $this->confirmationCode = $confirmationCode;
  }
  
  public function getConfirmationCode()
  {
    return $this->confirmationCode;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(EventReservationInfo::class, 'Google_Service_Walletobjects_EventReservationInfo');
