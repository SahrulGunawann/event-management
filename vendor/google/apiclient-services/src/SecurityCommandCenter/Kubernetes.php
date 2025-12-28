<?php


namespace Google\Service\SecurityCommandCenter;

class Kubernetes extends \Google\Collection
{
  protected $collection_key = 'roles';
  protected $accessReviewsType = AccessReview::class;
  protected $accessReviewsDataType = 'array';
  protected $bindingsType = GoogleCloudSecuritycenterV1Binding::class;
  protected $bindingsDataType = 'array';
  protected $nodePoolsType = NodePool::class;
  protected $nodePoolsDataType = 'array';
  protected $nodesType = Node::class;
  protected $nodesDataType = 'array';
  protected $objectsType = SecuritycenterObject::class;
  protected $objectsDataType = 'array';
  protected $podsType = Pod::class;
  protected $podsDataType = 'array';
  protected $rolesType = Role::class;
  protected $rolesDataType = 'array';

  
  public function setAccessReviews($accessReviews)
  {
    $this->accessReviews = $accessReviews;
  }
  
  public function getAccessReviews()
  {
    return $this->accessReviews;
  }
  
  public function setBindings($bindings)
  {
    $this->bindings = $bindings;
  }
  
  public function getBindings()
  {
    return $this->bindings;
  }
  
  public function setNodePools($nodePools)
  {
    $this->nodePools = $nodePools;
  }
  
  public function getNodePools()
  {
    return $this->nodePools;
  }
  
  public function setNodes($nodes)
  {
    $this->nodes = $nodes;
  }
  
  public function getNodes()
  {
    return $this->nodes;
  }
  
  public function setObjects($objects)
  {
    $this->objects = $objects;
  }
  
  public function getObjects()
  {
    return $this->objects;
  }
  
  public function setPods($pods)
  {
    $this->pods = $pods;
  }
  
  public function getPods()
  {
    return $this->pods;
  }
  
  public function setRoles($roles)
  {
    $this->roles = $roles;
  }
  
  public function getRoles()
  {
    return $this->roles;
  }
}


class_alias(Kubernetes::class, 'Google_Service_SecurityCommandCenter_Kubernetes');
