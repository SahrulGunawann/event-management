<?php


namespace Google\Service\Monitoring;

class Criteria extends \Google\Collection
{
  protected $collection_key = 'policies';
  
  public $filter;
  
  public $policies;

  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setPolicies($policies)
  {
    $this->policies = $policies;
  }
  
  public function getPolicies()
  {
    return $this->policies;
  }
}


class_alias(Criteria::class, 'Google_Service_Monitoring_Criteria');
