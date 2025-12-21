<?php


namespace Google\Service\ServiceConsumerManagement;

class OAuthRequirements extends \Google\Model
{
  
  public $canonicalScopes;

  
  public function setCanonicalScopes($canonicalScopes)
  {
    $this->canonicalScopes = $canonicalScopes;
  }
  
  public function getCanonicalScopes()
  {
    return $this->canonicalScopes;
  }
}


class_alias(OAuthRequirements::class, 'Google_Service_ServiceConsumerManagement_OAuthRequirements');
