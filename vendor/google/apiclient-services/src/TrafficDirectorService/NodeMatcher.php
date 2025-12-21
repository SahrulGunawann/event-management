<?php


namespace Google\Service\TrafficDirectorService;

class NodeMatcher extends \Google\Collection
{
  protected $collection_key = 'nodeMetadatas';
  protected $nodeIdType = StringMatcher::class;
  protected $nodeIdDataType = '';
  protected $nodeMetadatasType = StructMatcher::class;
  protected $nodeMetadatasDataType = 'array';

  
  public function setNodeId(StringMatcher $nodeId)
  {
    $this->nodeId = $nodeId;
  }
  
  public function getNodeId()
  {
    return $this->nodeId;
  }
  
  public function setNodeMetadatas($nodeMetadatas)
  {
    $this->nodeMetadatas = $nodeMetadatas;
  }
  
  public function getNodeMetadatas()
  {
    return $this->nodeMetadatas;
  }
}


class_alias(NodeMatcher::class, 'Google_Service_TrafficDirectorService_NodeMatcher');
