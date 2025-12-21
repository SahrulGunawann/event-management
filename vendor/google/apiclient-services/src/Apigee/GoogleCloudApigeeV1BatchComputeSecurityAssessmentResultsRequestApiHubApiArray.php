<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsRequestApiHubApiArray extends \Google\Collection
{
  protected $collection_key = 'apis';
  
  public $apis;

  
  public function setApis($apis)
  {
    $this->apis = $apis;
  }
  
  public function getApis()
  {
    return $this->apis;
  }
}


class_alias(GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsRequestApiHubApiArray::class, 'Google_Service_Apigee_GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsRequestApiHubApiArray');
