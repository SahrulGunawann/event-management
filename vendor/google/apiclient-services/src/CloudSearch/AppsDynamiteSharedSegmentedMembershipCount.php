<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedSegmentedMembershipCount extends \Google\Model
{
  
  public $memberType;
  
  public $membershipCount;
  
  public $membershipState;

  
  public function setMemberType($memberType)
  {
    $this->memberType = $memberType;
  }
  
  public function getMemberType()
  {
    return $this->memberType;
  }
  
  public function setMembershipCount($membershipCount)
  {
    $this->membershipCount = $membershipCount;
  }
  
  public function getMembershipCount()
  {
    return $this->membershipCount;
  }
  
  public function setMembershipState($membershipState)
  {
    $this->membershipState = $membershipState;
  }
  
  public function getMembershipState()
  {
    return $this->membershipState;
  }
}


class_alias(AppsDynamiteSharedSegmentedMembershipCount::class, 'Google_Service_CloudSearch_AppsDynamiteSharedSegmentedMembershipCount');
