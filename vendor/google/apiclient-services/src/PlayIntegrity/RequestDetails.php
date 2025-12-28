<?php


namespace Google\Service\PlayIntegrity;

class RequestDetails extends \Google\Model
{
  
  public $nonce;
  
  public $requestHash;
  
  public $requestPackageName;
  
  public $timestampMillis;

  
  public function setNonce($nonce)
  {
    $this->nonce = $nonce;
  }
  
  public function getNonce()
  {
    return $this->nonce;
  }
  
  public function setRequestHash($requestHash)
  {
    $this->requestHash = $requestHash;
  }
  
  public function getRequestHash()
  {
    return $this->requestHash;
  }
  
  public function setRequestPackageName($requestPackageName)
  {
    $this->requestPackageName = $requestPackageName;
  }
  
  public function getRequestPackageName()
  {
    return $this->requestPackageName;
  }
  
  public function setTimestampMillis($timestampMillis)
  {
    $this->timestampMillis = $timestampMillis;
  }
  
  public function getTimestampMillis()
  {
    return $this->timestampMillis;
  }
}


class_alias(RequestDetails::class, 'Google_Service_PlayIntegrity_RequestDetails');
