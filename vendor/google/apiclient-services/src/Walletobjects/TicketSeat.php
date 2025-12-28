<?php


namespace Google\Service\Walletobjects;

class TicketSeat extends \Google\Model
{
  public const FARE_CLASS_FARE_CLASS_UNSPECIFIED = 'FARE_CLASS_UNSPECIFIED';
  public const FARE_CLASS_ECONOMY = 'ECONOMY';
  
  public const FARE_CLASS_economy = 'economy';
  public const FARE_CLASS_FIRST = 'FIRST';
  
  public const FARE_CLASS_first = 'first';
  public const FARE_CLASS_BUSINESS = 'BUSINESS';
  
  public const FARE_CLASS_business = 'business';
  
  public $coach;
  protected $customFareClassType = LocalizedString::class;
  protected $customFareClassDataType = '';
  
  public $fareClass;
  
  public $seat;
  protected $seatAssignmentType = LocalizedString::class;
  protected $seatAssignmentDataType = '';

  
  public function setCoach($coach)
  {
    $this->coach = $coach;
  }
  
  public function getCoach()
  {
    return $this->coach;
  }
  
  public function setCustomFareClass(LocalizedString $customFareClass)
  {
    $this->customFareClass = $customFareClass;
  }
  
  public function getCustomFareClass()
  {
    return $this->customFareClass;
  }
  
  public function setFareClass($fareClass)
  {
    $this->fareClass = $fareClass;
  }
  
  public function getFareClass()
  {
    return $this->fareClass;
  }
  
  public function setSeat($seat)
  {
    $this->seat = $seat;
  }
  
  public function getSeat()
  {
    return $this->seat;
  }
  
  public function setSeatAssignment(LocalizedString $seatAssignment)
  {
    $this->seatAssignment = $seatAssignment;
  }
  
  public function getSeatAssignment()
  {
    return $this->seatAssignment;
  }
}


class_alias(TicketSeat::class, 'Google_Service_Walletobjects_TicketSeat');
