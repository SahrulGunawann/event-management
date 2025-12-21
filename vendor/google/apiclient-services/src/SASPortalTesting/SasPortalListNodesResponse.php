<?php


namespace Google\Service\SASPortalTesting;

class SasPortalListNodesResponse extends \Google\Collection
{
  protected $collection_key = 'nodes';
  
  public $nextPageToken;
  protected $nodesType = SasPortalNode::class;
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


class_alias(SasPortalListNodesResponse::class, 'Google_Service_SASPortalTesting_SasPortalListNodesResponse');
