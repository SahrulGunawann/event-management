<?php


namespace Google\Service\Gmail;

class HistoryMessageDeleted extends \Google\Model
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


class_alias(HistoryMessageDeleted::class, 'Google_Service_Gmail_HistoryMessageDeleted');
