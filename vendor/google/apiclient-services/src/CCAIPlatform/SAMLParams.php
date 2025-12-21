<?php


namespace Google\Service\CCAIPlatform;

class SAMLParams extends \Google\Collection
{
  protected $collection_key = 'authenticationContexts';
  
  public $authenticationContexts;
  
  public $certificate;
  
  public $emailMapping;
  
  public $entityId;
  
  public $ssoUri;
  
  public $userEmail;

  
  public function setAuthenticationContexts($authenticationContexts)
  {
    $this->authenticationContexts = $authenticationContexts;
  }
  
  public function getAuthenticationContexts()
  {
    return $this->authenticationContexts;
  }
  
  public function setCertificate($certificate)
  {
    $this->certificate = $certificate;
  }
  
  public function getCertificate()
  {
    return $this->certificate;
  }
  
  public function setEmailMapping($emailMapping)
  {
    $this->emailMapping = $emailMapping;
  }
  
  public function getEmailMapping()
  {
    return $this->emailMapping;
  }
  
  public function setEntityId($entityId)
  {
    $this->entityId = $entityId;
  }
  
  public function getEntityId()
  {
    return $this->entityId;
  }
  
  public function setSsoUri($ssoUri)
  {
    $this->ssoUri = $ssoUri;
  }
  
  public function getSsoUri()
  {
    return $this->ssoUri;
  }
  
  public function setUserEmail($userEmail)
  {
    $this->userEmail = $userEmail;
  }
  
  public function getUserEmail()
  {
    return $this->userEmail;
  }
}


class_alias(SAMLParams::class, 'Google_Service_CCAIPlatform_SAMLParams');
