<?php


namespace Google\Service\VMwareEngine;

class ListLoggingServersResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $loggingServersType = LoggingServer::class;
  protected $loggingServersDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setLoggingServers($loggingServers)
  {
    $this->loggingServers = $loggingServers;
  }
  
  public function getLoggingServers()
  {
    return $this->loggingServers;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListLoggingServersResponse::class, 'Google_Service_VMwareEngine_ListLoggingServersResponse');
