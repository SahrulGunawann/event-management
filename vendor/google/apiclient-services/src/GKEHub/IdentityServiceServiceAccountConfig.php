<?php


namespace Google\Service\GKEHub;

class IdentityServiceServiceAccountConfig extends \Google\Model
{
  protected $simpleBindCredentialsType = IdentityServiceSimpleBindCredentials::class;
  protected $simpleBindCredentialsDataType = '';

  
  public function setSimpleBindCredentials(IdentityServiceSimpleBindCredentials $simpleBindCredentials)
  {
    $this->simpleBindCredentials = $simpleBindCredentials;
  }
  
  public function getSimpleBindCredentials()
  {
    return $this->simpleBindCredentials;
  }
}


class_alias(IdentityServiceServiceAccountConfig::class, 'Google_Service_GKEHub_IdentityServiceServiceAccountConfig');
