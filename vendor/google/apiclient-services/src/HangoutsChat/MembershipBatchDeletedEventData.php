<?php


namespace Google\Service\HangoutsChat;

class MembershipBatchDeletedEventData extends \Google\Collection
{
  protected $collection_key = 'memberships';
  protected $membershipsType = MembershipDeletedEventData::class;
  protected $membershipsDataType = 'array';

  
  public function setMemberships($memberships)
  {
    $this->memberships = $memberships;
  }
  
  public function getMemberships()
  {
    return $this->memberships;
  }
}


class_alias(MembershipBatchDeletedEventData::class, 'Google_Service_HangoutsChat_MembershipBatchDeletedEventData');
