<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsRequestApiHubGatewayArray extends \Google\Collection
{
  protected $collection_key = 'gateways';
  
  public $gateways;

  
  public function setGateways($gateways)
  {
    $this->gateways = $gateways;
  }
  
  public function getGateways()
  {
    return $this->gateways;
  }
}


class_alias(GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsRequestApiHubGatewayArray::class, 'Google_Service_Apigee_GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsRequestApiHubGatewayArray');
