<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ProvisionOrganizationRequest extends \Google\Model
{
  
  public $analyticsRegion;
  
  public $authorizedNetwork;
  
  public $disableVpcPeering;
  
  public $runtimeLocation;

  
  public function setAnalyticsRegion($analyticsRegion)
  {
    $this->analyticsRegion = $analyticsRegion;
  }
  
  public function getAnalyticsRegion()
  {
    return $this->analyticsRegion;
  }
  
  public function setAuthorizedNetwork($authorizedNetwork)
  {
    $this->authorizedNetwork = $authorizedNetwork;
  }
  
  public function getAuthorizedNetwork()
  {
    return $this->authorizedNetwork;
  }
  
  public function setDisableVpcPeering($disableVpcPeering)
  {
    $this->disableVpcPeering = $disableVpcPeering;
  }
  
  public function getDisableVpcPeering()
  {
    return $this->disableVpcPeering;
  }
  
  public function setRuntimeLocation($runtimeLocation)
  {
    $this->runtimeLocation = $runtimeLocation;
  }
  
  public function getRuntimeLocation()
  {
    return $this->runtimeLocation;
  }
}


class_alias(GoogleCloudApigeeV1ProvisionOrganizationRequest::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ProvisionOrganizationRequest');
