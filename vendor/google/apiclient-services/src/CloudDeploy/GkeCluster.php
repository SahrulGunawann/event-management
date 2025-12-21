<?php


namespace Google\Service\CloudDeploy;

class GkeCluster extends \Google\Model
{
  
  public $cluster;
  
  public $dnsEndpoint;
  
  public $internalIp;
  
  public $proxyUrl;

  
  public function setCluster($cluster)
  {
    $this->cluster = $cluster;
  }
  
  public function getCluster()
  {
    return $this->cluster;
  }
  
  public function setDnsEndpoint($dnsEndpoint)
  {
    $this->dnsEndpoint = $dnsEndpoint;
  }
  
  public function getDnsEndpoint()
  {
    return $this->dnsEndpoint;
  }
  
  public function setInternalIp($internalIp)
  {
    $this->internalIp = $internalIp;
  }
  
  public function getInternalIp()
  {
    return $this->internalIp;
  }
  
  public function setProxyUrl($proxyUrl)
  {
    $this->proxyUrl = $proxyUrl;
  }
  
  public function getProxyUrl()
  {
    return $this->proxyUrl;
  }
}


class_alias(GkeCluster::class, 'Google_Service_CloudDeploy_GkeCluster');
