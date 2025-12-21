<?php


namespace Google\Service\DeveloperConnect;

class GoogleCloudRun extends \Google\Model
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


class_alias(GoogleCloudRun::class, 'Google_Service_DeveloperConnect_GoogleCloudRun');
