<?php


namespace Google\Service\HangoutsChat;

class ChatSpaceLinkData extends \Google\Model
{
  
  public $message;
  
  public $space;
  
  public $thread;

  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setSpace($space)
  {
    $this->space = $space;
  }
  
  public function getSpace()
  {
    return $this->space;
  }
  
  public function setThread($thread)
  {
    $this->thread = $thread;
  }
  
  public function getThread()
  {
    return $this->thread;
  }
}


class_alias(ChatSpaceLinkData::class, 'Google_Service_HangoutsChat_ChatSpaceLinkData');
