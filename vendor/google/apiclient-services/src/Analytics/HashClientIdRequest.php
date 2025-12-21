<?php


namespace Google\Service\Analytics;

class HashClientIdRequest extends \Google\Model
{
  
  public $clientId;
  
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


class_alias(HashClientIdRequest::class, 'Google_Service_Analytics_HashClientIdRequest');
