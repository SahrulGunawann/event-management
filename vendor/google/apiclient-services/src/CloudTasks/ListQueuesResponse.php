<?php


namespace Google\Service\CloudTasks;

class ListQueuesResponse extends \Google\Collection
{
  protected $collection_key = 'queues';
  
  public $nextPageToken;
  protected $queuesType = Queue::class;
  protected $queuesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setQueues($queues)
  {
    $this->queues = $queues;
  }
  
  public function getQueues()
  {
    return $this->queues;
  }
}


class_alias(ListQueuesResponse::class, 'Google_Service_CloudTasks_ListQueuesResponse');
