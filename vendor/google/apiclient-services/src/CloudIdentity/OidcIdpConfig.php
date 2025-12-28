<?php


namespace Google\Service\CloudIdentity;

class OidcIdpConfig extends \Google\Model
{
  
  public $changePasswordUri;
  
  public $issuerUri;

  
  public function setChangePasswordUri($changePasswordUri)
  {
    $this->changePasswordUri = $changePasswordUri;
  }
  
  public function getChangePasswordUri()
  {
    return $this->changePasswordUri;
  }
  
  public function setIssuerUri($issuerUri)
  {
    $this->issuerUri = $issuerUri;
  }
  
  public function getIssuerUri()
  {
    return $this->issuerUri;
  }
}


class_alias(OidcIdpConfig::class, 'Google_Service_CloudIdentity_OidcIdpConfig');
