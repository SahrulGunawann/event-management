<?php


namespace Google\Service\Container;

class ManagedOpenTelemetryConfig extends \Google\Model
{
  
  public const SCOPE_SCOPE_UNSPECIFIED = 'SCOPE_UNSPECIFIED';
  
  public const SCOPE_NONE = 'NONE';
  
  public const SCOPE_COLLECTION_AND_INSTRUMENTATION_COMPONENTS = 'COLLECTION_AND_INSTRUMENTATION_COMPONENTS';
  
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


class_alias(ManagedOpenTelemetryConfig::class, 'Google_Service_Container_ManagedOpenTelemetryConfig');
