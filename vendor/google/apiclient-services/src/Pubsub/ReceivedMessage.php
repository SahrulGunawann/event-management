<?php


namespace Google\Service\Pubsub;

class ReceivedMessage extends \Google\Model
{
  
  public $ackId;
  
  public $deliveryAttempt;
  protected $messageType = PubsubMessage::class;
  protected $messageDataType = '';

  
  public function setAckId($ackId)
  {
    $this->ackId = $ackId;
  }
  
  public function getAckId()
  {
    return $this->ackId;
  }
  
  public function setDeliveryAttempt($deliveryAttempt)
  {
    $this->deliveryAttempt = $deliveryAttempt;
  }
  
  public function getDeliveryAttempt()
  {
    return $this->deliveryAttempt;
  }
  
  public function setMessage(PubsubMessage $message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
}


class_alias(ReceivedMessage::class, 'Google_Service_Pubsub_ReceivedMessage');
