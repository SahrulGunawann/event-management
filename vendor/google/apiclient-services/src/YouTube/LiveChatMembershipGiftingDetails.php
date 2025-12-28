<?php


namespace Google\Service\YouTube;

class LiveChatMembershipGiftingDetails extends \Google\Model
{
  
  public $giftMembershipsCount;
  
  public $giftMembershipsLevelName;

  
  public function setGiftMembershipsCount($giftMembershipsCount)
  {
    $this->giftMembershipsCount = $giftMembershipsCount;
  }
  
  public function getGiftMembershipsCount()
  {
    return $this->giftMembershipsCount;
  }
  
  public function setGiftMembershipsLevelName($giftMembershipsLevelName)
  {
    $this->giftMembershipsLevelName = $giftMembershipsLevelName;
  }
  
  public function getGiftMembershipsLevelName()
  {
    return $this->giftMembershipsLevelName;
  }
}


class_alias(LiveChatMembershipGiftingDetails::class, 'Google_Service_YouTube_LiveChatMembershipGiftingDetails');
