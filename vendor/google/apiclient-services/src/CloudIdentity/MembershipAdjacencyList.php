<?php


namespace Google\Service\CloudIdentity;

class MembershipAdjacencyList extends \Google\Collection
{
  protected $collection_key = 'edges';
  protected $edgesType = Membership::class;
  protected $edgesDataType = 'array';
  
  public $group;

  
  public function setEdges($edges)
  {
    $this->edges = $edges;
  }
  
  public function getEdges()
  {
    return $this->edges;
  }
  
  public function setGroup($group)
  {
    $this->group = $group;
  }
  
  public function getGroup()
  {
    return $this->group;
  }
}


class_alias(MembershipAdjacencyList::class, 'Google_Service_CloudIdentity_MembershipAdjacencyList');
