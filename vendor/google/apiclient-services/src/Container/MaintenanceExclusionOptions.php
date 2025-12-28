<?php


namespace Google\Service\Container;

class MaintenanceExclusionOptions extends \Google\Model
{
  
  public const END_TIME_BEHAVIOR_END_TIME_BEHAVIOR_UNSPECIFIED = 'END_TIME_BEHAVIOR_UNSPECIFIED';
  
  public const END_TIME_BEHAVIOR_UNTIL_END_OF_SUPPORT = 'UNTIL_END_OF_SUPPORT';
  
  public const SCOPE_NO_UPGRADES = 'NO_UPGRADES';
  
  public const SCOPE_NO_MINOR_UPGRADES = 'NO_MINOR_UPGRADES';
  
  public const SCOPE_NO_MINOR_OR_NODE_UPGRADES = 'NO_MINOR_OR_NODE_UPGRADES';
  
  public $endTimeBehavior;
  
  public $scope;

  
  public function setEndTimeBehavior($endTimeBehavior)
  {
    $this->endTimeBehavior = $endTimeBehavior;
  }
  
  public function getEndTimeBehavior()
  {
    return $this->endTimeBehavior;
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


class_alias(MaintenanceExclusionOptions::class, 'Google_Service_Container_MaintenanceExclusionOptions');
