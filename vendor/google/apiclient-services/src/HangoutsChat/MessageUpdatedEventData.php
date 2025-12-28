<?php


namespace Google\Service\HangoutsChat;

class MessageUpdatedEventData extends \Google\Model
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


class_alias(MessageUpdatedEventData::class, 'Google_Service_HangoutsChat_MessageUpdatedEventData');
