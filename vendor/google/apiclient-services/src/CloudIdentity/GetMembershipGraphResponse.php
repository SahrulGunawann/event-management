<?php


namespace Google\Service\CloudIdentity;

class GetMembershipGraphResponse extends \Google\Collection
{
  protected $collection_key = 'groups';
  protected $adjacencyListType = MembershipAdjacencyList::class;
  protected $adjacencyListDataType = 'array';
  protected $groupsType = Group::class;
  protected $groupsDataType = 'array';

  
  public function setAdjacencyList($adjacencyList)
  {
    $this->adjacencyList = $adjacencyList;
  }
  
  public function getAdjacencyList()
  {
    return $this->adjacencyList;
  }
  
  public function setGroups($groups)
  {
    $this->groups = $groups;
  }
  
  public function getGroups()
  {
    return $this->groups;
  }
}


class_alias(GetMembershipGraphResponse::class, 'Google_Service_CloudIdentity_GetMembershipGraphResponse');
