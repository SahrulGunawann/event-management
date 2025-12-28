<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1LookupApiHubInstanceResponse extends \Google\Model
{
  protected $apiHubInstanceType = GoogleCloudApihubV1ApiHubInstance::class;
  protected $apiHubInstanceDataType = '';

  
  public function setApiHubInstance(GoogleCloudApihubV1ApiHubInstance $apiHubInstance)
  {
    $this->apiHubInstance = $apiHubInstance;
  }
  
  public function getApiHubInstance()
  {
    return $this->apiHubInstance;
  }
}


class_alias(GoogleCloudApihubV1LookupApiHubInstanceResponse::class, 'Google_Service_APIhub_GoogleCloudApihubV1LookupApiHubInstanceResponse');
