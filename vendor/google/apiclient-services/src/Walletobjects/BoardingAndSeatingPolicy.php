<?php


namespace Google\Service\Walletobjects;

class BoardingAndSeatingPolicy extends \Google\Model
{
  public const BOARDING_POLICY_BOARDING_POLICY_UNSPECIFIED = 'BOARDING_POLICY_UNSPECIFIED';
  public const BOARDING_POLICY_ZONE_BASED = 'ZONE_BASED';
  
  public const BOARDING_POLICY_zoneBased = 'zoneBased';
  public const BOARDING_POLICY_GROUP_BASED = 'GROUP_BASED';
  
  public const BOARDING_POLICY_groupBased = 'groupBased';
  public const BOARDING_POLICY_BOARDING_POLICY_OTHER = 'BOARDING_POLICY_OTHER';
  
  public const BOARDING_POLICY_boardingPolicyOther = 'boardingPolicyOther';
  public const SEAT_CLASS_POLICY_SEAT_CLASS_POLICY_UNSPECIFIED = 'SEAT_CLASS_POLICY_UNSPECIFIED';
  public const SEAT_CLASS_POLICY_CABIN_BASED = 'CABIN_BASED';
  
  public const SEAT_CLASS_POLICY_cabinBased = 'cabinBased';
  public const SEAT_CLASS_POLICY_CLASS_BASED = 'CLASS_BASED';
  
  public const SEAT_CLASS_POLICY_classBased = 'classBased';
  public const SEAT_CLASS_POLICY_TIER_BASED = 'TIER_BASED';
  
  public const SEAT_CLASS_POLICY_tierBased = 'tierBased';
  public const SEAT_CLASS_POLICY_SEAT_CLASS_POLICY_OTHER = 'SEAT_CLASS_POLICY_OTHER';
  
  public const SEAT_CLASS_POLICY_seatClassPolicyOther = 'seatClassPolicyOther';
  
  public $boardingPolicy;
  
  public $kind;
  
  public $seatClassPolicy;

  
  public function setBoardingPolicy($boardingPolicy)
  {
    $this->boardingPolicy = $boardingPolicy;
  }
  
  public function getBoardingPolicy()
  {
    return $this->boardingPolicy;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setSeatClassPolicy($seatClassPolicy)
  {
    $this->seatClassPolicy = $seatClassPolicy;
  }
  
  public function getSeatClassPolicy()
  {
    return $this->seatClassPolicy;
  }
}


class_alias(BoardingAndSeatingPolicy::class, 'Google_Service_Walletobjects_BoardingAndSeatingPolicy');
