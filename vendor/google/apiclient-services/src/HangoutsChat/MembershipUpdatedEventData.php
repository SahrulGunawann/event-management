<?php


namespace Google\Service\HangoutsChat;

class MembershipUpdatedEventData extends \Google\Model
{
  protected $membershipType = Membership::class;
  protected $membershipDataType = '';

  
  public function setMembership(Membership $membership)
  {
    $this->membership = $membership;
  }
  
  public function getMembership()
  {
    return $this->membership;
  }
}


class_alias(MembershipUpdatedEventData::class, 'Google_Service_HangoutsChat_MembershipUpdatedEventData');
