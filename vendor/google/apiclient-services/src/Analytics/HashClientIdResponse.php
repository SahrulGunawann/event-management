<?php


namespace Google\Service\Analytics;

class HashClientIdResponse extends \Google\Model
{
  
  public $clientId;
  
  public $hashedClientId;
  
  public $kind;
  
  public $webPropertyId;

  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setHashedClientId($hashedClientId)
  {
    $this->hashedClientId = $hashedClientId;
  }
  
  public function getHashedClientId()
  {
    return $this->hashedClientId;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setWebPropertyId($webPropertyId)
  {
    $this->webPropertyId = $webPropertyId;
  }
  
  public function getWebPropertyId()
  {
    return $this->webPropertyId;
  }
}


class_alias(HashClientIdResponse::class, 'Google_Service_Analytics_HashClientIdResponse');
