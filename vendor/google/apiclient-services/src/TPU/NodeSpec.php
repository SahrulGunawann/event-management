<?php


namespace Google\Service\TPU;

class NodeSpec extends \Google\Model
{
  protected $multisliceParamsType = MultisliceParams::class;
  protected $multisliceParamsDataType = '';
  protected $nodeType = Node::class;
  protected $nodeDataType = '';
  
  public $nodeId;
  
  public $parent;

  
  public function setMultisliceParams(MultisliceParams $multisliceParams)
  {
    $this->multisliceParams = $multisliceParams;
  }
  
  public function getMultisliceParams()
  {
    return $this->multisliceParams;
  }
  
  public function setNode(Node $node)
  {
    $this->node = $node;
  }
  
  public function getNode()
  {
    return $this->node;
  }
  
  public function setNodeId($nodeId)
  {
    $this->nodeId = $nodeId;
  }
  
  public function getNodeId()
  {
    return $this->nodeId;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
}


class_alias(NodeSpec::class, 'Google_Service_TPU_NodeSpec');
