<?php


namespace Google\Service\HangoutsChat;

class MembershipBatchCreatedEventData extends \Google\Collection
{
  protected $collection_key = 'memberships';
  protected $membershipsType = MembershipCreatedEventData::class;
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


class_alias(MembershipBatchCreatedEventData::class, 'Google_Service_HangoutsChat_MembershipBatchCreatedEventData');
