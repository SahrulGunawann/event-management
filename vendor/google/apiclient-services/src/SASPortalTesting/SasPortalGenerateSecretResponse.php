<?php


namespace Google\Service\SASPortalTesting;

class SasPortalGenerateSecretResponse extends \Google\Model
{
  
  public $secret;

  
  public function setSecret($secret)
  {
    $this->secret = $secret;
  }
  
  public function getSecret()
  {
    return $this->secret;
  }
}


class_alias(SasPortalGenerateSecretResponse::class, 'Google_Service_SASPortalTesting_SasPortalGenerateSecretResponse');
