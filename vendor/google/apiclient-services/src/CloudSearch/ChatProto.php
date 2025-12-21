<?php


namespace Google\Service\CloudSearch;

class ChatProto extends \Google\Model
{
  
  public $chatId;
  
  public $memberType;

  
  public function setChatId($chatId)
  {
    $this->chatId = $chatId;
  }
  
  public function getChatId()
  {
    return $this->chatId;
  }
  
  public function setMemberType($memberType)
  {
    $this->memberType = $memberType;
  }
  
  public function getMemberType()
  {
    return $this->memberType;
  }
}


class_alias(ChatProto::class, 'Google_Service_CloudSearch_ChatProto');
