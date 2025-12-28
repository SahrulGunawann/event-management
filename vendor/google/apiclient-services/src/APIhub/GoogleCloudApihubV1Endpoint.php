<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1Endpoint extends \Google\Model
{
  protected $applicationIntegrationEndpointDetailsType = GoogleCloudApihubV1ApplicationIntegrationEndpointDetails::class;
  protected $applicationIntegrationEndpointDetailsDataType = '';

  
  public function setApplicationIntegrationEndpointDetails(GoogleCloudApihubV1ApplicationIntegrationEndpointDetails $applicationIntegrationEndpointDetails)
  {
    $this->applicationIntegrationEndpointDetails = $applicationIntegrationEndpointDetails;
  }
  
  public function getApplicationIntegrationEndpointDetails()
  {
    return $this->applicationIntegrationEndpointDetails;
  }
}


class_alias(GoogleCloudApihubV1Endpoint::class, 'Google_Service_APIhub_GoogleCloudApihubV1Endpoint');
