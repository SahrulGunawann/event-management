<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Application extends \Google\Model
{
  
  public $baseUri;
  
  public $fullUri;

  
  public function setBaseUri($baseUri)
  {
    $this->baseUri = $baseUri;
  }
  
  public function getBaseUri()
  {
    return $this->baseUri;
  }
  
  public function setFullUri($fullUri)
  {
    $this->fullUri = $fullUri;
  }
  
  public function getFullUri()
  {
    return $this->fullUri;
  }
}


class_alias(GoogleCloudSecuritycenterV2Application::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Application');
