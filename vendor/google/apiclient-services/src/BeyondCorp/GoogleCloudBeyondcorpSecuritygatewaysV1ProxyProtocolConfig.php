<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpSecuritygatewaysV1ProxyProtocolConfig extends \Google\Collection
{
  
  public const GATEWAY_IDENTITY_GATEWAY_IDENTITY_UNSPECIFIED = 'GATEWAY_IDENTITY_UNSPECIFIED';
  
  public const GATEWAY_IDENTITY_RESOURCE_NAME = 'RESOURCE_NAME';
  protected $collection_key = 'allowedClientHeaders';
  
  public $allowedClientHeaders;
  
  public $clientIp;
  protected $contextualHeadersType = GoogleCloudBeyondcorpSecuritygatewaysV1ContextualHeaders::class;
  protected $contextualHeadersDataType = '';
  
  public $gatewayIdentity;
  
  public $metadataHeaders;

  
  public function setAllowedClientHeaders($allowedClientHeaders)
  {
    $this->allowedClientHeaders = $allowedClientHeaders;
  }
  
  public function getAllowedClientHeaders()
  {
    return $this->allowedClientHeaders;
  }
  
  public function setClientIp($clientIp)
  {
    $this->clientIp = $clientIp;
  }
  
  public function getClientIp()
  {
    return $this->clientIp;
  }
  
  public function setContextualHeaders(GoogleCloudBeyondcorpSecuritygatewaysV1ContextualHeaders $contextualHeaders)
  {
    $this->contextualHeaders = $contextualHeaders;
  }
  
  public function getContextualHeaders()
  {
    return $this->contextualHeaders;
  }
  
  public function setGatewayIdentity($gatewayIdentity)
  {
    $this->gatewayIdentity = $gatewayIdentity;
  }
  
  public function getGatewayIdentity()
  {
    return $this->gatewayIdentity;
  }
  
  public function setMetadataHeaders($metadataHeaders)
  {
    $this->metadataHeaders = $metadataHeaders;
  }
  
  public function getMetadataHeaders()
  {
    return $this->metadataHeaders;
  }
}


class_alias(GoogleCloudBeyondcorpSecuritygatewaysV1ProxyProtocolConfig::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpSecuritygatewaysV1ProxyProtocolConfig');
