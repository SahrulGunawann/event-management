<?php


namespace Google\Service\CloudIdentity;

class ExpiryDetail extends \Google\Model
{
  
  public $expireTime;

  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
}


class_alias(ExpiryDetail::class, 'Google_Service_CloudIdentity_ExpiryDetail');
