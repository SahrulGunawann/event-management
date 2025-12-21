<?php


namespace Google\Service\Gmail;

class HistoryMessageAdded extends \Google\Model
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


class_alias(HistoryMessageAdded::class, 'Google_Service_Gmail_HistoryMessageAdded');
