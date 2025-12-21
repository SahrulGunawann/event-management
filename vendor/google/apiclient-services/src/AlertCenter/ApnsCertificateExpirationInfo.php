<?php


namespace Google\Service\AlertCenter;

class ApnsCertificateExpirationInfo extends \Google\Model
{
  
  public $appleId;
  
  public $expirationTime;
  
  public $uid;

  
  public function setAppleId($appleId)
  {
    $this->appleId = $appleId;
  }
  
  public function getAppleId()
  {
    return $this->appleId;
  }
  
  public function setExpirationTime($expirationTime)
  {
    $this->expirationTime = $expirationTime;
  }
  
  public function getExpirationTime()
  {
    return $this->expirationTime;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
}


class_alias(ApnsCertificateExpirationInfo::class, 'Google_Service_AlertCenter_ApnsCertificateExpirationInfo');
