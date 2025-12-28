<?php


namespace Google\Service\SecurityCommandCenter;

class SimulateSecurityHealthAnalyticsCustomModuleRequest extends \Google\Model
{
  protected $customConfigType = GoogleCloudSecuritycenterV1CustomConfig::class;
  protected $customConfigDataType = '';
  protected $resourceType = SimulatedResource::class;
  protected $resourceDataType = '';

  
  public function setCustomConfig(GoogleCloudSecuritycenterV1CustomConfig $customConfig)
  {
    $this->customConfig = $customConfig;
  }
  
  public function getCustomConfig()
  {
    return $this->customConfig;
  }
  
  public function setResource(SimulatedResource $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(SimulateSecurityHealthAnalyticsCustomModuleRequest::class, 'Google_Service_SecurityCommandCenter_SimulateSecurityHealthAnalyticsCustomModuleRequest');
