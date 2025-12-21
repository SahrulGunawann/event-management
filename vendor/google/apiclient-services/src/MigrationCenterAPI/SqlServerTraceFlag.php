<?php


namespace Google\Service\MigrationCenterAPI;

class SqlServerTraceFlag extends \Google\Model
{
  
  public const SCOPE_SCOPE_UNSPECIFIED = 'SCOPE_UNSPECIFIED';
  
  public const SCOPE_OFF = 'OFF';
  
  public const SCOPE_GLOBAL = 'GLOBAL';
  
  public const SCOPE_SESSION = 'SESSION';
  
  public $scope;
  
  public $traceFlagName;

  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
  
  public function setTraceFlagName($traceFlagName)
  {
    $this->traceFlagName = $traceFlagName;
  }
  
  public function getTraceFlagName()
  {
    return $this->traceFlagName;
  }
}


class_alias(SqlServerTraceFlag::class, 'Google_Service_MigrationCenterAPI_SqlServerTraceFlag');
