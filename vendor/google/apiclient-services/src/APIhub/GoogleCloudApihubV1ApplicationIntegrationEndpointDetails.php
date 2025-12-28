<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ApplicationIntegrationEndpointDetails extends \Google\Model
{
  
  public $triggerId;
  
  public $uri;

  
  public function setTriggerId($triggerId)
  {
    $this->triggerId = $triggerId;
  }
  
  public function getTriggerId()
  {
    return $this->triggerId;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GoogleCloudApihubV1ApplicationIntegrationEndpointDetails::class, 'Google_Service_APIhub_GoogleCloudApihubV1ApplicationIntegrationEndpointDetails');
