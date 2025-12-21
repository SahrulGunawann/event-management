<?php


namespace Google\Service\YouTube;

class ChannelProfileDetails extends \Google\Model
{
  
  public $channelId;
  
  public $channelUrl;
  
  public $displayName;
  
  public $profileImageUrl;

  
  public function setChannelId($channelId)
  {
    $this->channelId = $channelId;
  }
  
  public function getChannelId()
  {
    return $this->channelId;
  }
  
  public function setChannelUrl($channelUrl)
  {
    $this->channelUrl = $channelUrl;
  }
  
  public function getChannelUrl()
  {
    return $this->channelUrl;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setProfileImageUrl($profileImageUrl)
  {
    $this->profileImageUrl = $profileImageUrl;
  }
  
  public function getProfileImageUrl()
  {
    return $this->profileImageUrl;
  }
}


class_alias(ChannelProfileDetails::class, 'Google_Service_YouTube_ChannelProfileDetails');
