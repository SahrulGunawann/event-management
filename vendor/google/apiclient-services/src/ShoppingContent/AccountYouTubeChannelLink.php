<?php


namespace Google\Service\ShoppingContent;

class AccountYouTubeChannelLink extends \Google\Model
{
  
  public $channelId;
  
  public $status;

  
  public function setChannelId($channelId)
  {
    $this->channelId = $channelId;
  }
  
  public function getChannelId()
  {
    return $this->channelId;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(AccountYouTubeChannelLink::class, 'Google_Service_ShoppingContent_AccountYouTubeChannelLink');
