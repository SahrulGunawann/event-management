<?php


namespace Google\Service\Networkconnectivity;

class GoogleRpcErrorInfo extends \Google\Model
{
  
  public $domain;
  
  public $metadata;
  
  public $reason;

  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
}


class_alias(GoogleRpcErrorInfo::class, 'Google_Service_Networkconnectivity_GoogleRpcErrorInfo');
