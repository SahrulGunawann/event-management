<?php


namespace Google\Service\NetworkServices;

class ServiceLbPolicyIsolationConfig extends \Google\Model
{
  
  public const ISOLATION_GRANULARITY_ISOLATION_GRANULARITY_UNSPECIFIED = 'ISOLATION_GRANULARITY_UNSPECIFIED';
  
  public const ISOLATION_GRANULARITY_REGION = 'REGION';
  
  public const ISOLATION_MODE_ISOLATION_MODE_UNSPECIFIED = 'ISOLATION_MODE_UNSPECIFIED';
  
  public const ISOLATION_MODE_NEAREST = 'NEAREST';
  
  public const ISOLATION_MODE_STRICT = 'STRICT';
  
  public $isolationGranularity;
  
  public $isolationMode;

  
  public function setIsolationGranularity($isolationGranularity)
  {
    $this->isolationGranularity = $isolationGranularity;
  }
  
  public function getIsolationGranularity()
  {
    return $this->isolationGranularity;
  }
  
  public function setIsolationMode($isolationMode)
  {
    $this->isolationMode = $isolationMode;
  }
  
  public function getIsolationMode()
  {
    return $this->isolationMode;
  }
}


class_alias(ServiceLbPolicyIsolationConfig::class, 'Google_Service_NetworkServices_ServiceLbPolicyIsolationConfig');
