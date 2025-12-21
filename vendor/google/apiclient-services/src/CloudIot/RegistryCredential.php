<?php


namespace Google\Service\CloudIot;

class RegistryCredential extends \Google\Model
{
  protected $publicKeyCertificateType = PublicKeyCertificate::class;
  protected $publicKeyCertificateDataType = '';

  
  public function setPublicKeyCertificate(PublicKeyCertificate $publicKeyCertificate)
  {
    $this->publicKeyCertificate = $publicKeyCertificate;
  }
  
  public function getPublicKeyCertificate()
  {
    return $this->publicKeyCertificate;
  }
}


class_alias(RegistryCredential::class, 'Google_Service_CloudIot_RegistryCredential');
