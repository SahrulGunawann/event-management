<?php


namespace Google\Service\Connectors;

class ListConnectorVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $connectorVersionsType = ConnectorVersion::class;
  protected $connectorVersionsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setConnectorVersions($connectorVersions)
  {
    $this->connectorVersions = $connectorVersions;
  }
  
  public function getConnectorVersions()
  {
    return $this->connectorVersions;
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


class_alias(ListConnectorVersionsResponse::class, 'Google_Service_Connectors_ListConnectorVersionsResponse');
