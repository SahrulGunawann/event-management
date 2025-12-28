<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2RuleRedirectAction extends \Google\Model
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


class_alias(GoogleCloudRetailV2RuleRedirectAction::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2RuleRedirectAction');
