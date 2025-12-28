<?php


namespace Google\Service\CloudIdentity;

class SamlIdpConfig extends \Google\Model
{
  
  public $changePasswordUri;
  
  public $entityId;
  
  public $logoutRedirectUri;
  
  public $singleSignOnServiceUri;

  
  public function setChangePasswordUri($changePasswordUri)
  {
    $this->changePasswordUri = $changePasswordUri;
  }
  
  public function getChangePasswordUri()
  {
    return $this->changePasswordUri;
  }
  
  public function setEntityId($entityId)
  {
    $this->entityId = $entityId;
  }
  
  public function getEntityId()
  {
    return $this->entityId;
  }
  
  public function setLogoutRedirectUri($logoutRedirectUri)
  {
    $this->logoutRedirectUri = $logoutRedirectUri;
  }
  
  public function getLogoutRedirectUri()
  {
    return $this->logoutRedirectUri;
  }
  
  public function setSingleSignOnServiceUri($singleSignOnServiceUri)
  {
    $this->singleSignOnServiceUri = $singleSignOnServiceUri;
  }
  
  public function getSingleSignOnServiceUri()
  {
    return $this->singleSignOnServiceUri;
  }
}


class_alias(SamlIdpConfig::class, 'Google_Service_CloudIdentity_SamlIdpConfig');
