<?php


namespace Google\Service\CloudHealthcare;

class IngestMessageResponse extends \Google\Model
{
  
  public $hl7Ack;
  protected $messageType = Message::class;
  protected $messageDataType = '';

  
  public function setHl7Ack($hl7Ack)
  {
    $this->hl7Ack = $hl7Ack;
  }
  
  public function getHl7Ack()
  {
    return $this->hl7Ack;
  }
  
  public function setMessage(Message $message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
}


class_alias(IngestMessageResponse::class, 'Google_Service_CloudHealthcare_IngestMessageResponse');
