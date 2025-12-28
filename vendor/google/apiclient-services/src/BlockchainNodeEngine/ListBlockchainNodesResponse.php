<?php


namespace Google\Service\BlockchainNodeEngine;

class ListBlockchainNodesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $blockchainNodesType = BlockchainNode::class;
  protected $blockchainNodesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setBlockchainNodes($blockchainNodes)
  {
    $this->blockchainNodes = $blockchainNodes;
  }
  
  public function getBlockchainNodes()
  {
    return $this->blockchainNodes;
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


class_alias(ListBlockchainNodesResponse::class, 'Google_Service_BlockchainNodeEngine_ListBlockchainNodesResponse');
