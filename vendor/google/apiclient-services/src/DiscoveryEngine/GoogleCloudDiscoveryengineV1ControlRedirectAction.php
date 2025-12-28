<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ControlRedirectAction extends \Google\Model
{
  
  public $redirectUri;

  
  public function setRedirectUri($redirectUri)
  {
    $this->redirectUri = $redirectUri;
  }
  
  public function getRedirectUri()
  {
    return $this->redirectUri;
  }
}


class_alias(GoogleCloudDiscoveryengineV1ControlRedirectAction::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ControlRedirectAction');
