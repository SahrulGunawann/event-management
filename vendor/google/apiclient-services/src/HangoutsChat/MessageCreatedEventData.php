<?php


namespace Google\Service\HangoutsChat;

class MessageCreatedEventData extends \Google\Model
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


class_alias(MessageCreatedEventData::class, 'Google_Service_HangoutsChat_MessageCreatedEventData');
