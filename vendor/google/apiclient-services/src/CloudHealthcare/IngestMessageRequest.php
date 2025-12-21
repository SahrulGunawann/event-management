<?php


namespace Google\Service\CloudHealthcare;

class IngestMessageRequest extends \Google\Model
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


class_alias(IngestMessageRequest::class, 'Google_Service_CloudHealthcare_IngestMessageRequest');
