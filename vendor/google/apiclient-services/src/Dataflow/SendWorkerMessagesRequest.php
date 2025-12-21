<?php


namespace Google\Service\Dataflow;

class SendWorkerMessagesRequest extends \Google\Collection
{
  protected $collection_key = 'workerMessages';
  
  public $location;
  protected $workerMessagesType = WorkerMessage::class;
  protected $workerMessagesDataType = 'array';

  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setWorkerMessages($workerMessages)
  {
    $this->workerMessages = $workerMessages;
  }
  
  public function getWorkerMessages()
  {
    return $this->workerMessages;
  }
}


class_alias(SendWorkerMessagesRequest::class, 'Google_Service_Dataflow_SendWorkerMessagesRequest');
