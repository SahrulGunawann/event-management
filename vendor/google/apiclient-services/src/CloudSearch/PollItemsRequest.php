<?php


namespace Google\Service\CloudSearch;

class PollItemsRequest extends \Google\Collection
{
  protected $collection_key = 'statusCodes';
  
  public $connectorName;
  protected $debugOptionsType = DebugOptions::class;
  protected $debugOptionsDataType = '';
  
  public $limit;
  
  public $queue;
  
  public $statusCodes;

  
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
  
  public function setLimit($limit)
  {
    $this->limit = $limit;
  }
  
  public function getLimit()
  {
    return $this->limit;
  }
  
  public function setQueue($queue)
  {
    $this->queue = $queue;
  }
  
  public function getQueue()
  {
    return $this->queue;
  }
  
  public function setStatusCodes($statusCodes)
  {
    $this->statusCodes = $statusCodes;
  }
  
  public function getStatusCodes()
  {
    return $this->statusCodes;
  }
}


class_alias(PollItemsRequest::class, 'Google_Service_CloudSearch_PollItemsRequest');
