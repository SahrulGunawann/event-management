<?php


namespace Google\Service\HangoutsChat;

class MembershipBatchUpdatedEventData extends \Google\Collection
{
  protected $collection_key = 'memberships';
  protected $membershipsType = MembershipUpdatedEventData::class;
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


class_alias(MembershipBatchUpdatedEventData::class, 'Google_Service_HangoutsChat_MembershipBatchUpdatedEventData');
