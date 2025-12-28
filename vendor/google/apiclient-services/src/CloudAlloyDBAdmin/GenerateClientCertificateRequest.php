<?php


namespace Google\Service\CloudAlloyDBAdmin;

class GenerateClientCertificateRequest extends \Google\Model
{
  
  public $certDuration;
  
  public $publicKey;
  
  public $requestId;
  
  public $useMetadataExchange;

  
  public function setCertDuration($certDuration)
  {
    $this->certDuration = $certDuration;
  }
  
  public function getCertDuration()
  {
    return $this->certDuration;
  }
  
  public function setPublicKey($publicKey)
  {
    $this->publicKey = $publicKey;
  }
  
  public function getPublicKey()
  {
    return $this->publicKey;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setUseMetadataExchange($useMetadataExchange)
  {
    $this->useMetadataExchange = $useMetadataExchange;
  }
  
  public function getUseMetadataExchange()
  {
    return $this->useMetadataExchange;
  }
}


class_alias(GenerateClientCertificateRequest::class, 'Google_Service_CloudAlloyDBAdmin_GenerateClientCertificateRequest');
