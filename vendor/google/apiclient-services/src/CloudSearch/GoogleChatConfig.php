<?php


namespace Google\Service\CloudSearch;

class GoogleChatConfig extends \Google\Model
{
  
  public $chatGroupId;

  
  public function setChatGroupId($chatGroupId)
  {
    $this->chatGroupId = $chatGroupId;
  }
  
  public function getChatGroupId()
  {
    return $this->chatGroupId;
  }
}


class_alias(GoogleChatConfig::class, 'Google_Service_CloudSearch_GoogleChatConfig');
