<?php


namespace Google\Service\CloudRedis;

class TlsCertificate extends \Google\Model
{
  
  public $cert;
  
  public $createTime;
  
  public $expireTime;
  
  public $serialNumber;
  
  public $sha1Fingerprint;

  
  public function setCert($cert)
  {
    $this->cert = $cert;
  }
  
  public function getCert()
  {
    return $this->cert;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setSerialNumber($serialNumber)
  {
    $this->serialNumber = $serialNumber;
  }
  
  public function getSerialNumber()
  {
    return $this->serialNumber;
  }
  
  public function setSha1Fingerprint($sha1Fingerprint)
  {
    $this->sha1Fingerprint = $sha1Fingerprint;
  }
  
  public function getSha1Fingerprint()
  {
    return $this->sha1Fingerprint;
  }
}


class_alias(TlsCertificate::class, 'Google_Service_CloudRedis_TlsCertificate');
