<?php


namespace Google\Service\Appengine;

class IdentityAwareProxy extends \Google\Model
{
  
  public $enabled;
  
  public $oauth2ClientId;
  
  public $oauth2ClientSecret;
  
  public $oauth2ClientSecretSha256;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setOauth2ClientId($oauth2ClientId)
  {
    $this->oauth2ClientId = $oauth2ClientId;
  }
  
  public function getOauth2ClientId()
  {
    return $this->oauth2ClientId;
  }
  
  public function setOauth2ClientSecret($oauth2ClientSecret)
  {
    $this->oauth2ClientSecret = $oauth2ClientSecret;
  }
  
  public function getOauth2ClientSecret()
  {
    return $this->oauth2ClientSecret;
  }
  
  public function setOauth2ClientSecretSha256($oauth2ClientSecretSha256)
  {
    $this->oauth2ClientSecretSha256 = $oauth2ClientSecretSha256;
  }
  
  public function getOauth2ClientSecretSha256()
  {
    return $this->oauth2ClientSecretSha256;
  }
}


class_alias(IdentityAwareProxy::class, 'Google_Service_Appengine_IdentityAwareProxy');
