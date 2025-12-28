<?php


namespace Google\Service\CloudHealthcare;

class CreateMessageRequest extends \Google\Model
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


class_alias(CreateMessageRequest::class, 'Google_Service_CloudHealthcare_CreateMessageRequest');
