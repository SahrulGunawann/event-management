<?php


namespace Google\Service\CloudWorkstations;

class GenerateAccessTokenRequest extends \Google\Model
{
  
  public $expireTime;
  
  public $port;
  
  public $ttl;

  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
  }
  
  public function setTtl($ttl)
  {
    $this->ttl = $ttl;
  }
  
  public function getTtl()
  {
    return $this->ttl;
  }
}


class_alias(GenerateAccessTokenRequest::class, 'Google_Service_CloudWorkstations_GenerateAccessTokenRequest');
