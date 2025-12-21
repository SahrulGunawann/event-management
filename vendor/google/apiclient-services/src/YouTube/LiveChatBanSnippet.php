<?php


namespace Google\Service\YouTube;

class LiveChatBanSnippet extends \Google\Model
{
  
  public const TYPE_liveChatBanTypeUnspecified = 'liveChatBanTypeUnspecified';
  
  public const TYPE_permanent = 'permanent';
  
  public const TYPE_temporary = 'temporary';
  
  public $banDurationSeconds;
  protected $bannedUserDetailsType = ChannelProfileDetails::class;
  protected $bannedUserDetailsDataType = '';
  
  public $liveChatId;
  
  public $type;

  
  public function setBanDurationSeconds($banDurationSeconds)
  {
    $this->banDurationSeconds = $banDurationSeconds;
  }
  
  public function getBanDurationSeconds()
  {
    return $this->banDurationSeconds;
  }
  
  public function setBannedUserDetails(ChannelProfileDetails $bannedUserDetails)
  {
    $this->bannedUserDetails = $bannedUserDetails;
  }
  
  public function getBannedUserDetails()
  {
    return $this->bannedUserDetails;
  }
  
  public function setLiveChatId($liveChatId)
  {
    $this->liveChatId = $liveChatId;
  }
  
  public function getLiveChatId()
  {
    return $this->liveChatId;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(LiveChatBanSnippet::class, 'Google_Service_YouTube_LiveChatBanSnippet');
