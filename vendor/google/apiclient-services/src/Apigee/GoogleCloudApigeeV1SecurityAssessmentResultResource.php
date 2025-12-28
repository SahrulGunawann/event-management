<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SecurityAssessmentResultResource extends \Google\Model
{
  
  public const TYPE_RESOURCE_TYPE_UNSPECIFIED = 'RESOURCE_TYPE_UNSPECIFIED';
  
  public const TYPE_API_PROXY = 'API_PROXY';
  
  public const TYPE_API_HUB_DEPLOYMENT = 'API_HUB_DEPLOYMENT';
  protected $apiHubDeploymentDetailsType = GoogleCloudApigeeV1SecurityAssessmentResultResourceApiHubDeploymentDetails::class;
  protected $apiHubDeploymentDetailsDataType = '';
  
  public $name;
  
  public $resourceRevisionId;
  
  public $type;

  
  public function setApiHubDeploymentDetails(GoogleCloudApigeeV1SecurityAssessmentResultResourceApiHubDeploymentDetails $apiHubDeploymentDetails)
  {
    $this->apiHubDeploymentDetails = $apiHubDeploymentDetails;
  }
  
  public function getApiHubDeploymentDetails()
  {
    return $this->apiHubDeploymentDetails;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResourceRevisionId($resourceRevisionId)
  {
    $this->resourceRevisionId = $resourceRevisionId;
  }
  
  public function getResourceRevisionId()
  {
    return $this->resourceRevisionId;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudApigeeV1SecurityAssessmentResultResource::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SecurityAssessmentResultResource');
