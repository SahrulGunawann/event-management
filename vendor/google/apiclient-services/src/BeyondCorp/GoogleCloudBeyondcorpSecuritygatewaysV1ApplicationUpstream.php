<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpSecuritygatewaysV1ApplicationUpstream extends \Google\Model
{
  protected $egressPolicyType = GoogleCloudBeyondcorpSecuritygatewaysV1EgressPolicy::class;
  protected $egressPolicyDataType = '';
  protected $externalType = GoogleCloudBeyondcorpSecuritygatewaysV1ApplicationUpstreamExternal::class;
  protected $externalDataType = '';
  protected $networkType = GoogleCloudBeyondcorpSecuritygatewaysV1ApplicationUpstreamNetwork::class;
  protected $networkDataType = '';
  protected $proxyProtocolType = GoogleCloudBeyondcorpSecuritygatewaysV1ProxyProtocolConfig::class;
  protected $proxyProtocolDataType = '';

  
  public function setEgressPolicy(GoogleCloudBeyondcorpSecuritygatewaysV1EgressPolicy $egressPolicy)
  {
    $this->egressPolicy = $egressPolicy;
  }
  
  public function getEgressPolicy()
  {
    return $this->egressPolicy;
  }
  
  public function setExternal(GoogleCloudBeyondcorpSecuritygatewaysV1ApplicationUpstreamExternal $external)
  {
    $this->external = $external;
  }
  
  public function getExternal()
  {
    return $this->external;
  }
  
  public function setNetwork(GoogleCloudBeyondcorpSecuritygatewaysV1ApplicationUpstreamNetwork $network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setProxyProtocol(GoogleCloudBeyondcorpSecuritygatewaysV1ProxyProtocolConfig $proxyProtocol)
  {
    $this->proxyProtocol = $proxyProtocol;
  }
  
  public function getProxyProtocol()
  {
    return $this->proxyProtocol;
  }
}


class_alias(GoogleCloudBeyondcorpSecuritygatewaysV1ApplicationUpstream::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpSecuritygatewaysV1ApplicationUpstream');
