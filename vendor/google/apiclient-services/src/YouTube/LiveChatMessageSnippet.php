<?php


namespace Google\Service\YouTube;

class LiveChatMessageSnippet extends \Google\Model
{
  public const TYPE_invalidType = 'invalidType';
  public const TYPE_textMessageEvent = 'textMessageEvent';
  public const TYPE_tombstone = 'tombstone';
  public const TYPE_fanFundingEvent = 'fanFundingEvent';
  public const TYPE_chatEndedEvent = 'chatEndedEvent';
  public const TYPE_sponsorOnlyModeStartedEvent = 'sponsorOnlyModeStartedEvent';
  public const TYPE_sponsorOnlyModeEndedEvent = 'sponsorOnlyModeEndedEvent';
  public const TYPE_newSponsorEvent = 'newSponsorEvent';
  public const TYPE_memberMilestoneChatEvent = 'memberMilestoneChatEvent';
  public const TYPE_membershipGiftingEvent = 'membershipGiftingEvent';
  public const TYPE_giftMembershipReceivedEvent = 'giftMembershipReceivedEvent';
  public const TYPE_messageDeletedEvent = 'messageDeletedEvent';
  public const TYPE_messageRetractedEvent = 'messageRetractedEvent';
  public const TYPE_userBannedEvent = 'userBannedEvent';
  public const TYPE_superChatEvent = 'superChatEvent';
  public const TYPE_superStickerEvent = 'superStickerEvent';
  public const TYPE_pollEvent = 'pollEvent';
  
  public $authorChannelId;
  
  public $displayMessage;
  protected $fanFundingEventDetailsType = LiveChatFanFundingEventDetails::class;
  protected $fanFundingEventDetailsDataType = '';
  protected $giftMembershipReceivedDetailsType = LiveChatGiftMembershipReceivedDetails::class;
  protected $giftMembershipReceivedDetailsDataType = '';
  
  public $hasDisplayContent;
  
  public $liveChatId;
  protected $memberMilestoneChatDetailsType = LiveChatMemberMilestoneChatDetails::class;
  protected $memberMilestoneChatDetailsDataType = '';
  protected $membershipGiftingDetailsType = LiveChatMembershipGiftingDetails::class;
  protected $membershipGiftingDetailsDataType = '';
  protected $messageDeletedDetailsType = LiveChatMessageDeletedDetails::class;
  protected $messageDeletedDetailsDataType = '';
  protected $messageRetractedDetailsType = LiveChatMessageRetractedDetails::class;
  protected $messageRetractedDetailsDataType = '';
  protected $newSponsorDetailsType = LiveChatNewSponsorDetails::class;
  protected $newSponsorDetailsDataType = '';
  protected $pollDetailsType = LiveChatPollDetails::class;
  protected $pollDetailsDataType = '';
  
  public $publishedAt;
  protected $superChatDetailsType = LiveChatSuperChatDetails::class;
  protected $superChatDetailsDataType = '';
  protected $superStickerDetailsType = LiveChatSuperStickerDetails::class;
  protected $superStickerDetailsDataType = '';
  protected $textMessageDetailsType = LiveChatTextMessageDetails::class;
  protected $textMessageDetailsDataType = '';
  
  public $type;
  protected $userBannedDetailsType = LiveChatUserBannedMessageDetails::class;
  protected $userBannedDetailsDataType = '';

  
  public function setAuthorChannelId($authorChannelId)
  {
    $this->authorChannelId = $authorChannelId;
  }
  
  public function getAuthorChannelId()
  {
    return $this->authorChannelId;
  }
  
  public function setDisplayMessage($displayMessage)
  {
    $this->displayMessage = $displayMessage;
  }
  
  public function getDisplayMessage()
  {
    return $this->displayMessage;
  }
  
  public function setFanFundingEventDetails(LiveChatFanFundingEventDetails $fanFundingEventDetails)
  {
    $this->fanFundingEventDetails = $fanFundingEventDetails;
  }
  
  public function getFanFundingEventDetails()
  {
    return $this->fanFundingEventDetails;
  }
  
  public function setGiftMembershipReceivedDetails(LiveChatGiftMembershipReceivedDetails $giftMembershipReceivedDetails)
  {
    $this->giftMembershipReceivedDetails = $giftMembershipReceivedDetails;
  }
  
  public function getGiftMembershipReceivedDetails()
  {
    return $this->giftMembershipReceivedDetails;
  }
  
  public function setHasDisplayContent($hasDisplayContent)
  {
    $this->hasDisplayContent = $hasDisplayContent;
  }
  
  public function getHasDisplayContent()
  {
    return $this->hasDisplayContent;
  }
  
  public function setLiveChatId($liveChatId)
  {
    $this->liveChatId = $liveChatId;
  }
  
  public function getLiveChatId()
  {
    return $this->liveChatId;
  }
  
  public function setMemberMilestoneChatDetails(LiveChatMemberMilestoneChatDetails $memberMilestoneChatDetails)
  {
    $this->memberMilestoneChatDetails = $memberMilestoneChatDetails;
  }
  
  public function getMemberMilestoneChatDetails()
  {
    return $this->memberMilestoneChatDetails;
  }
  
  public function setMembershipGiftingDetails(LiveChatMembershipGiftingDetails $membershipGiftingDetails)
  {
    $this->membershipGiftingDetails = $membershipGiftingDetails;
  }
  
  public function getMembershipGiftingDetails()
  {
    return $this->membershipGiftingDetails;
  }
  
  public function setMessageDeletedDetails(LiveChatMessageDeletedDetails $messageDeletedDetails)
  {
    $this->messageDeletedDetails = $messageDeletedDetails;
  }
  
  public function getMessageDeletedDetails()
  {
    return $this->messageDeletedDetails;
  }
  
  public function setMessageRetractedDetails(LiveChatMessageRetractedDetails $messageRetractedDetails)
  {
    $this->messageRetractedDetails = $messageRetractedDetails;
  }
  
  public function getMessageRetractedDetails()
  {
    return $this->messageRetractedDetails;
  }
  
  public function setNewSponsorDetails(LiveChatNewSponsorDetails $newSponsorDetails)
  {
    $this->newSponsorDetails = $newSponsorDetails;
  }
  
  public function getNewSponsorDetails()
  {
    return $this->newSponsorDetails;
  }
  
  public function setPollDetails(LiveChatPollDetails $pollDetails)
  {
    $this->pollDetails = $pollDetails;
  }
  
  public function getPollDetails()
  {
    return $this->pollDetails;
  }
  
  public function setPublishedAt($publishedAt)
  {
    $this->publishedAt = $publishedAt;
  }
  
  public function getPublishedAt()
  {
    return $this->publishedAt;
  }
  
  public function setSuperChatDetails(LiveChatSuperChatDetails $superChatDetails)
  {
    $this->superChatDetails = $superChatDetails;
  }
  
  public function getSuperChatDetails()
  {
    return $this->superChatDetails;
  }
  
  public function setSuperStickerDetails(LiveChatSuperStickerDetails $superStickerDetails)
  {
    $this->superStickerDetails = $superStickerDetails;
  }
  
  public function getSuperStickerDetails()
  {
    return $this->superStickerDetails;
  }
  
  public function setTextMessageDetails(LiveChatTextMessageDetails $textMessageDetails)
  {
    $this->textMessageDetails = $textMessageDetails;
  }
  
  public function getTextMessageDetails()
  {
    return $this->textMessageDetails;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUserBannedDetails(LiveChatUserBannedMessageDetails $userBannedDetails)
  {
    $this->userBannedDetails = $userBannedDetails;
  }
  
  public function getUserBannedDetails()
  {
    return $this->userBannedDetails;
  }
}


class_alias(LiveChatMessageSnippet::class, 'Google_Service_YouTube_LiveChatMessageSnippet');
