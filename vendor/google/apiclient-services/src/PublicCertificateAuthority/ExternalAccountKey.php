<?php


namespace Google\Service\PublicCertificateAuthority;

class ExternalAccountKey extends \Google\Model
{
  
  public $b64MacKey;
  
  public $keyId;
  
  public $name;

  
  public function setB64MacKey($b64MacKey)
  {
    $this->b64MacKey = $b64MacKey;
  }
  
  public function getB64MacKey()
  {
    return $this->b64MacKey;
  }
  
  public function setKeyId($keyId)
  {
    $this->keyId = $keyId;
  }
  
  public function getKeyId()
  {
    return $this->keyId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(ExternalAccountKey::class, 'Google_Service_PublicCertificateAuthority_ExternalAccountKey');
