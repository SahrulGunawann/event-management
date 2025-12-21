<?php


namespace Google\Service\CCAIPlatform;

class SamlConfig extends \Google\Model
{
  
  public $cert;
  
  public $emailMapping;
  
  public $entityId;
  
  public $loginUri;

  
  public function setCert($cert)
  {
    $this->cert = $cert;
  }
  
  public function getCert()
  {
    return $this->cert;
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
  
  public function setLoginUri($loginUri)
  {
    $this->loginUri = $loginUri;
  }
  
  public function getLoginUri()
  {
    return $this->loginUri;
  }
}


class_alias(SamlConfig::class, 'Google_Service_CCAIPlatform_SamlConfig');
