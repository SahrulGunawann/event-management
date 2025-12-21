<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SecurityProfileV2ProfileAssessmentConfigApiHubGatewayTypeArray extends \Google\Collection
{
  protected $collection_key = 'gatewayTypes';
  
  public $gatewayTypes;

  
  public function setGatewayTypes($gatewayTypes)
  {
    $this->gatewayTypes = $gatewayTypes;
  }
  
  public function getGatewayTypes()
  {
    return $this->gatewayTypes;
  }
}


class_alias(GoogleCloudApigeeV1SecurityProfileV2ProfileAssessmentConfigApiHubGatewayTypeArray::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SecurityProfileV2ProfileAssessmentConfigApiHubGatewayTypeArray');
