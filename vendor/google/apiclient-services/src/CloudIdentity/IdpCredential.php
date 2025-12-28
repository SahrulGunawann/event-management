<?php


namespace Google\Service\CloudIdentity;

class IdpCredential extends \Google\Model
{
  protected $dsaKeyInfoType = DsaPublicKeyInfo::class;
  protected $dsaKeyInfoDataType = '';
  
  public $name;
  protected $rsaKeyInfoType = RsaPublicKeyInfo::class;
  protected $rsaKeyInfoDataType = '';
  
  public $updateTime;

  
  public function setDsaKeyInfo(DsaPublicKeyInfo $dsaKeyInfo)
  {
    $this->dsaKeyInfo = $dsaKeyInfo;
  }
  
  public function getDsaKeyInfo()
  {
    return $this->dsaKeyInfo;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRsaKeyInfo(RsaPublicKeyInfo $rsaKeyInfo)
  {
    $this->rsaKeyInfo = $rsaKeyInfo;
  }
  
  public function getRsaKeyInfo()
  {
    return $this->rsaKeyInfo;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(IdpCredential::class, 'Google_Service_CloudIdentity_IdpCredential');
