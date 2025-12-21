<?php


namespace Google\Service\Container;

class TopologyManager extends \Google\Model
{
  
  public $policy;
  
  public $scope;

  
  public function setPolicy($policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
}


class_alias(TopologyManager::class, 'Google_Service_Container_TopologyManager');
