<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1UpdateEndpointLongRunningRequest extends \Google\Model
{
  protected $endpointType = GoogleCloudAiplatformV1Endpoint::class;
  protected $endpointDataType = '';

  
  public function setEndpoint(GoogleCloudAiplatformV1Endpoint $endpoint)
  {
    $this->endpoint = $endpoint;
  }
  
  public function getEndpoint()
  {
    return $this->endpoint;
  }
}


class_alias(GoogleCloudAiplatformV1UpdateEndpointLongRunningRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1UpdateEndpointLongRunningRequest');
