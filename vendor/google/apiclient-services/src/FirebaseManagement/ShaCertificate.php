<?php


namespace Google\Service\FirebaseManagement;

class ShaCertificate extends \Google\Model
{
  
  public const CERT_TYPE_SHA_CERTIFICATE_TYPE_UNSPECIFIED = 'SHA_CERTIFICATE_TYPE_UNSPECIFIED';
  
  public const CERT_TYPE_SHA_1 = 'SHA_1';
  
  public const CERT_TYPE_SHA_256 = 'SHA_256';
  
  public $certType;
  
  public $name;
  
  public $shaHash;

  
  public function setCertType($certType)
  {
    $this->certType = $certType;
  }
  
  public function getCertType()
  {
    return $this->certType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setShaHash($shaHash)
  {
    $this->shaHash = $shaHash;
  }
  
  public function getShaHash()
  {
    return $this->shaHash;
  }
}


class_alias(ShaCertificate::class, 'Google_Service_FirebaseManagement_ShaCertificate');
