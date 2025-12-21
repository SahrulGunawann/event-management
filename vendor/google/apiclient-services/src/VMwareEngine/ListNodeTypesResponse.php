<?php


namespace Google\Service\VMwareEngine;

class ListNodeTypesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $nodeTypesType = NodeType::class;
  protected $nodeTypesDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setNodeTypes($nodeTypes)
  {
    $this->nodeTypes = $nodeTypes;
  }
  
  public function getNodeTypes()
  {
    return $this->nodeTypes;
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


class_alias(ListNodeTypesResponse::class, 'Google_Service_VMwareEngine_ListNodeTypesResponse');
