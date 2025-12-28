<?php


namespace Google\Service\TrafficDirectorService;

class ClientStatusRequest extends \Google\Collection
{
  protected $collection_key = 'nodeMatchers';
  
  public $excludeResourceContents;
  protected $nodeType = Node::class;
  protected $nodeDataType = '';
  protected $nodeMatchersType = NodeMatcher::class;
  protected $nodeMatchersDataType = 'array';

  
  public function setExcludeResourceContents($excludeResourceContents)
  {
    $this->excludeResourceContents = $excludeResourceContents;
  }
  
  public function getExcludeResourceContents()
  {
    return $this->excludeResourceContents;
  }
  
  public function setNode(Node $node)
  {
    $this->node = $node;
  }
  
  public function getNode()
  {
    return $this->node;
  }
  
  public function setNodeMatchers($nodeMatchers)
  {
    $this->nodeMatchers = $nodeMatchers;
  }
  
  public function getNodeMatchers()
  {
    return $this->nodeMatchers;
  }
}


class_alias(ClientStatusRequest::class, 'Google_Service_TrafficDirectorService_ClientStatusRequest');
