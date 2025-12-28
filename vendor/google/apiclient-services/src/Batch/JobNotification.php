<?php


namespace Google\Service\Batch;

class JobNotification extends \Google\Model
{
  protected $messageType = Message::class;
  protected $messageDataType = '';
  
  public $pubsubTopic;

  
  public function setMessage(Message $message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setPubsubTopic($pubsubTopic)
  {
    $this->pubsubTopic = $pubsubTopic;
  }
  
  public function getPubsubTopic()
  {
    return $this->pubsubTopic;
  }
}


class_alias(JobNotification::class, 'Google_Service_Batch_JobNotification');
