<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsRequestResourceArray extends \Google\Collection
{
  protected $collection_key = 'resources';
  protected $resourcesType = GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsRequestResourceArrayResource::class;
  protected $resourcesDataType = 'array';

  
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
}


class_alias(GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsRequestResourceArray::class, 'Google_Service_Apigee_GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsRequestResourceArray');
