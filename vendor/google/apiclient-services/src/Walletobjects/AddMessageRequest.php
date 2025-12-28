<?php


namespace Google\Service\Walletobjects;

class AddMessageRequest extends \Google\Model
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


class_alias(AddMessageRequest::class, 'Google_Service_Walletobjects_AddMessageRequest');
