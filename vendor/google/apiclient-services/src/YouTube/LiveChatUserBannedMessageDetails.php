<?php


namespace Google\Service\YouTube;

class LiveChatUserBannedMessageDetails extends \Google\Model
{
  public const BAN_TYPE_permanent = 'permanent';
  public const BAN_TYPE_temporary = 'temporary';
  
  public $banDurationSeconds;
  
  public $banType;
  protected $bannedUserDetailsType = ChannelProfileDetails::class;
  protected $bannedUserDetailsDataType = '';

  
  public function setBanDurationSeconds($banDurationSeconds)
  {
    $this->banDurationSeconds = $banDurationSeconds;
  }
  
  public function getBanDurationSeconds()
  {
    return $this->banDurationSeconds;
  }
  
  public function setBanType($banType)
  {
    $this->banType = $banType;
  }
  
  public function getBanType()
  {
    return $this->banType;
  }
  
  public function setBannedUserDetails(ChannelProfileDetails $bannedUserDetails)
  {
    $this->bannedUserDetails = $bannedUserDetails;
  }
  
  public function getBannedUserDetails()
  {
    return $this->bannedUserDetails;
  }
}


class_alias(LiveChatUserBannedMessageDetails::class, 'Google_Service_YouTube_LiveChatUserBannedMessageDetails');
