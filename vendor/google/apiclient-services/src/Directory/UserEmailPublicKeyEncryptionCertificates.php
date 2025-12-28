<?php


namespace Google\Service\Directory;

class UserEmailPublicKeyEncryptionCertificates extends \Google\Model
{
  protected $internal_gapi_mappings = [
        "isDefault" => "is_default",
  ];
  
  public $certificate;
  
  public $isDefault;
  
  public $state;

  
  public function setCertificate($certificate)
  {
    $this->certificate = $certificate;
  }
  
  public function getCertificate()
  {
    return $this->certificate;
  }
  
  public function setIsDefault($isDefault)
  {
    $this->isDefault = $isDefault;
  }
  
  public function getIsDefault()
  {
    return $this->isDefault;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(UserEmailPublicKeyEncryptionCertificates::class, 'Google_Service_Directory_UserEmailPublicKeyEncryptionCertificates');
