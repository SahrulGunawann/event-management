<?php


namespace Google\Service\CloudScheduler;

class OidcToken extends \Google\Model
{
  
  public $audience;
  
  public $serviceAccountEmail;

  
  public function setAudience($audience)
  {
    $this->audience = $audience;
  }
  
  public function getAudience()
  {
    return $this->audience;
  }
  
  public function setServiceAccountEmail($serviceAccountEmail)
  {
    $this->serviceAccountEmail = $serviceAccountEmail;
  }
  
  public function getServiceAccountEmail()
  {
    return $this->serviceAccountEmail;
  }
}


class_alias(OidcToken::class, 'Google_Service_CloudScheduler_OidcToken');
