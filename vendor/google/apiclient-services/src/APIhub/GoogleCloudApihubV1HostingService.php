<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1HostingService extends \Google\Model
{
  
  public $serviceUri;

  
  public function setServiceUri($serviceUri)
  {
    $this->serviceUri = $serviceUri;
  }
  
  public function getServiceUri()
  {
    return $this->serviceUri;
  }
}


class_alias(GoogleCloudApihubV1HostingService::class, 'Google_Service_APIhub_GoogleCloudApihubV1HostingService');
