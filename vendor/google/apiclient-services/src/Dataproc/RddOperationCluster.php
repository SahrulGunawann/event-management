<?php


namespace Google\Service\Dataproc;

class RddOperationCluster extends \Google\Collection
{
  protected $collection_key = 'childNodes';
  protected $childClustersType = RddOperationCluster::class;
  protected $childClustersDataType = 'array';
  protected $childNodesType = RddOperationNode::class;
  protected $childNodesDataType = 'array';
  
  public $name;
  
  public $rddClusterId;

  
  public function setChildClusters($childClusters)
  {
    $this->childClusters = $childClusters;
  }
  
  public function getChildClusters()
  {
    return $this->childClusters;
  }
  
  public function setChildNodes($childNodes)
  {
    $this->childNodes = $childNodes;
  }
  
  public function getChildNodes()
  {
    return $this->childNodes;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRddClusterId($rddClusterId)
  {
    $this->rddClusterId = $rddClusterId;
  }
  
  public function getRddClusterId()
  {
    return $this->rddClusterId;
  }
}


class_alias(RddOperationCluster::class, 'Google_Service_Dataproc_RddOperationCluster');
