<?php


namespace Google\Service\Dataflow;

class BoundedTrieNode extends \Google\Model
{
  protected $childrenType = BoundedTrieNode::class;
  protected $childrenDataType = 'map';
  
  public $truncated;

  
  public function setChildren($children)
  {
    $this->children = $children;
  }
  
  public function getChildren()
  {
    return $this->children;
  }
  
  public function setTruncated($truncated)
  {
    $this->truncated = $truncated;
  }
  
  public function getTruncated()
  {
    return $this->truncated;
  }
}


class_alias(BoundedTrieNode::class, 'Google_Service_Dataflow_BoundedTrieNode');
