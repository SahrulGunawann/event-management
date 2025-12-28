<?php


namespace Google\Service\CloudIdentity;

class PolicyQuery extends \Google\Model
{
  
  public $group;
  
  public $orgUnit;
  
  public $query;
  
  public $sortOrder;

  
  public function setGroup($group)
  {
    $this->group = $group;
  }
  
  public function getGroup()
  {
    return $this->group;
  }
  
  public function setOrgUnit($orgUnit)
  {
    $this->orgUnit = $orgUnit;
  }
  
  public function getOrgUnit()
  {
    return $this->orgUnit;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  public function setSortOrder($sortOrder)
  {
    $this->sortOrder = $sortOrder;
  }
  public function getSortOrder()
  {
    return $this->sortOrder;
  }
}


class_alias(PolicyQuery::class, 'Google_Service_CloudIdentity_PolicyQuery');
