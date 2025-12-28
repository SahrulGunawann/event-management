<?php


namespace Google\Service\VMMigrationService;

class ListDatacenterConnectorsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $datacenterConnectorsType = DatacenterConnector::class;
  protected $datacenterConnectorsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setDatacenterConnectors($datacenterConnectors)
  {
    $this->datacenterConnectors = $datacenterConnectors;
  }
  
  public function getDatacenterConnectors()
  {
    return $this->datacenterConnectors;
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


class_alias(ListDatacenterConnectorsResponse::class, 'Google_Service_VMMigrationService_ListDatacenterConnectorsResponse');
