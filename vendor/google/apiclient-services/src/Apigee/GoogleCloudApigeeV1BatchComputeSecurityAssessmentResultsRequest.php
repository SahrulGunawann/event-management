<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsRequest extends \Google\Model
{
  protected $apiHubApisType = GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsRequestApiHubApiArray::class;
  protected $apiHubApisDataType = '';
  protected $apiHubGatewaysType = GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsRequestApiHubGatewayArray::class;
  protected $apiHubGatewaysDataType = '';
  protected $includeType = GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsRequestResourceArray::class;
  protected $includeDataType = '';
  protected $includeAllResourcesType = GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsRequestIncludeAll::class;
  protected $includeAllResourcesDataType = '';
  
  public $pageSize;
  
  public $pageToken;
  
  public $profile;
  
  public $scope;

  
  public function setApiHubApis(GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsRequestApiHubApiArray $apiHubApis)
  {
    $this->apiHubApis = $apiHubApis;
  }
  
  public function getApiHubApis()
  {
    return $this->apiHubApis;
  }
  
  public function setApiHubGateways(GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsRequestApiHubGatewayArray $apiHubGateways)
  {
    $this->apiHubGateways = $apiHubGateways;
  }
  
  public function getApiHubGateways()
  {
    return $this->apiHubGateways;
  }
  
  public function setInclude(GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsRequestResourceArray $include)
  {
    $this->include = $include;
  }
  
  public function getInclude()
  {
    return $this->include;
  }
  
  public function setIncludeAllResources(GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsRequestIncludeAll $includeAllResources)
  {
    $this->includeAllResources = $includeAllResources;
  }
  
  public function getIncludeAllResources()
  {
    return $this->includeAllResources;
  }
  
  public function setPageSize($pageSize)
  {
    $this->pageSize = $pageSize;
  }
  
  public function getPageSize()
  {
    return $this->pageSize;
  }
  
  public function setPageToken($pageToken)
  {
    $this->pageToken = $pageToken;
  }
  
  public function getPageToken()
  {
    return $this->pageToken;
  }
  
  public function setProfile($profile)
  {
    $this->profile = $profile;
  }
  
  public function getProfile()
  {
    return $this->profile;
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


class_alias(GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsRequest::class, 'Google_Service_Apigee_GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsRequest');
