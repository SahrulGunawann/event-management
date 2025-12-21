<?php


namespace Google\Service\YouTube;

class LiveChatModeratorSnippet extends \Google\Model
{
  
  public $liveChatId;
  protected $moderatorDetailsType = ChannelProfileDetails::class;
  protected $moderatorDetailsDataType = '';

  
  public function setLiveChatId($liveChatId)
  {
    $this->liveChatId = $liveChatId;
  }
  
  public function getLiveChatId()
  {
    return $this->liveChatId;
  }
  
  public function setModeratorDetails(ChannelProfileDetails $moderatorDetails)
  {
    $this->moderatorDetails = $moderatorDetails;
  }
  
  public function getModeratorDetails()
  {
    return $this->moderatorDetails;
  }
}


class_alias(LiveChatModeratorSnippet::class, 'Google_Service_YouTube_LiveChatModeratorSnippet');
