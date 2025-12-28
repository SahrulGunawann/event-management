<?php


namespace Google\Service\HangoutsChat;

class MessageDeletedEventData extends \Google\Model
{
  protected $messageType = Message::class;
  protected $messageDataType = '';

  
  public function setMessage(Message $message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
}


class_alias(MessageDeletedEventData::class, 'Google_Service_HangoutsChat_MessageDeletedEventData');
