<?php


namespace Google\Service\CloudSearch;

class ChatConfig extends \Google\Model
{
  
  public $chatType;
  protected $googleChatConfigType = GoogleChatConfig::class;
  protected $googleChatConfigDataType = '';

  
  public function setChatType($chatType)
  {
    $this->chatType = $chatType;
  }
  
  public function getChatType()
  {
    return $this->chatType;
  }
  
  public function setGoogleChatConfig(GoogleChatConfig $googleChatConfig)
  {
    $this->googleChatConfig = $googleChatConfig;
  }
  
  public function getGoogleChatConfig()
  {
    return $this->googleChatConfig;
  }
}


class_alias(ChatConfig::class, 'Google_Service_CloudSearch_ChatConfig');
