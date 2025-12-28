<?php


namespace Google\Service\HangoutsChat;

class MembershipDeletedEventData extends \Google\Model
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


class_alias(MembershipDeletedEventData::class, 'Google_Service_HangoutsChat_MembershipDeletedEventData');
