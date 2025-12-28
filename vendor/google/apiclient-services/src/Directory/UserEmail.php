<?php


namespace Google\Service\Directory;

class UserEmail extends \Google\Model
{
  protected $internal_gapi_mappings = [
        "publicKeyEncryptionCertificates" => "public_key_encryption_certificates",
  ];
  
  public $address;
  
  public $customType;
  
  public $primary;
  protected $publicKeyEncryptionCertificatesType = UserEmailPublicKeyEncryptionCertificates::class;
  protected $publicKeyEncryptionCertificatesDataType = '';
  
  public $type;

  
  public function setAddress($address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setCustomType($customType)
  {
    $this->customType = $customType;
  }
  
  public function getCustomType()
  {
    return $this->customType;
  }
  
  public function setPrimary($primary)
  {
    $this->primary = $primary;
  }
  
  public function getPrimary()
  {
    return $this->primary;
  }
  
  public function setPublicKeyEncryptionCertificates(UserEmailPublicKeyEncryptionCertificates $publicKeyEncryptionCertificates)
  {
    $this->publicKeyEncryptionCertificates = $publicKeyEncryptionCertificates;
  }
  
  public function getPublicKeyEncryptionCertificates()
  {
    return $this->publicKeyEncryptionCertificates;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(UserEmail::class, 'Google_Service_Directory_UserEmail');
