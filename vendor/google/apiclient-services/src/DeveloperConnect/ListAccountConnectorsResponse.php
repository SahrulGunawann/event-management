<?php


namespace Google\Service\DeveloperConnect;

class ListAccountConnectorsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $accountConnectorsType = AccountConnector::class;
  protected $accountConnectorsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setAccountConnectors($accountConnectors)
  {
    $this->accountConnectors = $accountConnectors;
  }
  
  public function getAccountConnectors()
  {
    return $this->accountConnectors;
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


class_alias(ListAccountConnectorsResponse::class, 'Google_Service_DeveloperConnect_ListAccountConnectorsResponse');
