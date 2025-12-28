<?php


namespace Google\Service\Container;

class AutoMonitoringConfig extends \Google\Model
{
  
  public const SCOPE_SCOPE_UNSPECIFIED = 'SCOPE_UNSPECIFIED';
  
  public const SCOPE_ALL = 'ALL';
  
  public const SCOPE_NONE = 'NONE';
  
  public $scope;

  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
}


class_alias(AutoMonitoringConfig::class, 'Google_Service_Container_AutoMonitoringConfig');
