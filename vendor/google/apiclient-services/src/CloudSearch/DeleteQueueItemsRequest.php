<?php


namespace Google\Service\CloudSearch;

class DeleteQueueItemsRequest extends \Google\Model
{
  
  public $connectorName;
  protected $debugOptionsType = DebugOptions::class;
  protected $debugOptionsDataType = '';
  
  public $queue;

  
  public function setConnectorName($connectorName)
  {
    $this->connectorName = $connectorName;
  }
  
  public function getConnectorName()
  {
    return $this->connectorName;
  }
  
  public function setDebugOptions(DebugOptions $debugOptions)
  {
    $this->debugOptions = $debugOptions;
  }
  
  public function getDebugOptions()
  {
    return $this->debugOptions;
  }
  
  public function setQueue($queue)
  {
    $this->queue = $queue;
  }
  
  public function getQueue()
  {
    return $this->queue;
  }
}


class_alias(DeleteQueueItemsRequest::class, 'Google_Service_CloudSearch_DeleteQueueItemsRequest');
