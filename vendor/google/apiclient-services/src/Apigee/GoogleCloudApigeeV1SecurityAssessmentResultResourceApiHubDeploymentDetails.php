<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SecurityAssessmentResultResourceApiHubDeploymentDetails extends \Google\Model
{
  
  public const GATEWAY_TYPE_API_HUB_GATEWAY_TYPE_UNSPECIFIED = 'API_HUB_GATEWAY_TYPE_UNSPECIFIED';
  
  public const GATEWAY_TYPE_APIGEE_X = 'APIGEE_X';
  
  public const GATEWAY_TYPE_APIGEE_HYBRID = 'APIGEE_HYBRID';
  
  public const GATEWAY_TYPE_APIGEE_EDGE = 'APIGEE_EDGE';
  
  public const GATEWAY_TYPE_APIGEE_OPDK = 'APIGEE_OPDK';
  
  public $displayName;
  
  public $gateway;
  
  public $gatewayType;
  
  public $resourceUri;
  
  public $sourceProject;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setGateway($gateway)
  {
    $this->gateway = $gateway;
  }
  
  public function getGateway()
  {
    return $this->gateway;
  }
  
  public function setGatewayType($gatewayType)
  {
    $this->gatewayType = $gatewayType;
  }
  
  public function getGatewayType()
  {
    return $this->gatewayType;
  }
  
  public function setResourceUri($resourceUri)
  {
    $this->resourceUri = $resourceUri;
  }
  
  public function getResourceUri()
  {
    return $this->resourceUri;
  }
  
  public function setSourceProject($sourceProject)
  {
    $this->sourceProject = $sourceProject;
  }
  
  public function getSourceProject()
  {
    return $this->sourceProject;
  }
}


class_alias(GoogleCloudApigeeV1SecurityAssessmentResultResourceApiHubDeploymentDetails::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SecurityAssessmentResultResourceApiHubDeploymentDetails');
