<?php


namespace Google\Service\SecurityCommandCenter;

class AttackPath extends \Google\Collection
{
  protected $collection_key = 'pathNodes';
  protected $edgesType = AttackPathEdge::class;
  protected $edgesDataType = 'array';
  
  public $name;
  protected $pathNodesType = AttackPathNode::class;
  protected $pathNodesDataType = 'array';

  
  public function setEdges($edges)
  {
    $this->edges = $edges;
  }
  
  public function getEdges()
  {
    return $this->edges;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPathNodes($pathNodes)
  {
    $this->pathNodes = $pathNodes;
  }
  
  public function getPathNodes()
  {
    return $this->pathNodes;
  }
}


class_alias(AttackPath::class, 'Google_Service_SecurityCommandCenter_AttackPath');
