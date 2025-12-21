<?php


namespace Google\Service\Gmail;

class SmimeInfo extends \Google\Model
{
  
  public $encryptedKeyPassword;
  
  public $expiration;
  
  public $id;
  
  public $isDefault;
  
  public $issuerCn;
  
  public $pem;
  
  public $pkcs12;

  
  public function setEncryptedKeyPassword($encryptedKeyPassword)
  {
    $this->encryptedKeyPassword = $encryptedKeyPassword;
  }
  
  public function getEncryptedKeyPassword()
  {
    return $this->encryptedKeyPassword;
  }
  
  public function setExpiration($expiration)
  {
    $this->expiration = $expiration;
  }
  
  public function getExpiration()
  {
    return $this->expiration;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIsDefault($isDefault)
  {
    $this->isDefault = $isDefault;
  }
  
  public function getIsDefault()
  {
    return $this->isDefault;
  }
  
  public function setIssuerCn($issuerCn)
  {
    $this->issuerCn = $issuerCn;
  }
  
  public function getIssuerCn()
  {
    return $this->issuerCn;
  }
  
  public function setPem($pem)
  {
    $this->pem = $pem;
  }
  
  public function getPem()
  {
    return $this->pem;
  }
  
  public function setPkcs12($pkcs12)
  {
    $this->pkcs12 = $pkcs12;
  }
  
  public function getPkcs12()
  {
    return $this->pkcs12;
  }
}


class_alias(SmimeInfo::class, 'Google_Service_Gmail_SmimeInfo');
