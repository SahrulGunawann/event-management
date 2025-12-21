<?php


namespace Google\Service\YouTube;

class LiveChatGiftMembershipReceivedDetails extends \Google\Model
{
  
  public $associatedMembershipGiftingMessageId;
  
  public $gifterChannelId;
  
  public $memberLevelName;

  
  public function setAssociatedMembershipGiftingMessageId($associatedMembershipGiftingMessageId)
  {
    $this->associatedMembershipGiftingMessageId = $associatedMembershipGiftingMessageId;
  }
  
  public function getAssociatedMembershipGiftingMessageId()
  {
    return $this->associatedMembershipGiftingMessageId;
  }
  
  public function setGifterChannelId($gifterChannelId)
  {
    $this->gifterChannelId = $gifterChannelId;
  }
  
  public function getGifterChannelId()
  {
    return $this->gifterChannelId;
  }
  
  public function setMemberLevelName($memberLevelName)
  {
    $this->memberLevelName = $memberLevelName;
  }
  
  public function getMemberLevelName()
  {
    return $this->memberLevelName;
  }
}


class_alias(LiveChatGiftMembershipReceivedDetails::class, 'Google_Service_YouTube_LiveChatGiftMembershipReceivedDetails');
