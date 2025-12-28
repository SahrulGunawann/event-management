<?php


namespace Google\Service\VMwareEngine;

class ListNodesResponse extends \Google\Collection
{
  protected $collection_key = 'nodes';
  
  public $nextPageToken;
  protected $nodesType = Node::class;
  protected $nodesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setNodes($nodes)
  {
    $this->nodes = $nodes;
  }
  
  public function getNodes()
  {
    return $this->nodes;
  }
}


class_alias(ListNodesResponse::class, 'Google_Service_VMwareEngine_ListNodesResponse');
