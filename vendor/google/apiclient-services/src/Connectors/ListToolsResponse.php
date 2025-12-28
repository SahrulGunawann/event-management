<?php


namespace Google\Service\Connectors;

class ListToolsResponse extends \Google\Collection
{
  protected $collection_key = 'tools';
  
  public $metadata;
  
  public $nextPageToken;
  protected $toolsType = Tool::class;
  protected $toolsDataType = 'array';

  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTools($tools)
  {
    $this->tools = $tools;
  }
  
  public function getTools()
  {
    return $this->tools;
  }
}


class_alias(ListToolsResponse::class, 'Google_Service_Connectors_ListToolsResponse');
