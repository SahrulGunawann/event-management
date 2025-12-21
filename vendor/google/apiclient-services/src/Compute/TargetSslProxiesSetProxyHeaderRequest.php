<?php


namespace Google\Service\Compute;

class TargetSslProxiesSetProxyHeaderRequest extends \Google\Model
{
  public const PROXY_HEADER_NONE = 'NONE';
  public const PROXY_HEADER_PROXY_V1 = 'PROXY_V1';
  
  public $proxyHeader;

  
  public function setProxyHeader($proxyHeader)
  {
    $this->proxyHeader = $proxyHeader;
  }
  
  public function getProxyHeader()
  {
    return $this->proxyHeader;
  }
}


class_alias(TargetSslProxiesSetProxyHeaderRequest::class, 'Google_Service_Compute_TargetSslProxiesSetProxyHeaderRequest');
