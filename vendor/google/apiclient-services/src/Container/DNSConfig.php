<?php


namespace Google\Service\Container;

class DNSConfig extends \Google\Model
{
  
  public const CLUSTER_DNS_PROVIDER_UNSPECIFIED = 'PROVIDER_UNSPECIFIED';
  
  public const CLUSTER_DNS_PLATFORM_DEFAULT = 'PLATFORM_DEFAULT';
  
  public const CLUSTER_DNS_CLOUD_DNS = 'CLOUD_DNS';
  
  public const CLUSTER_DNS_KUBE_DNS = 'KUBE_DNS';
  
  public const CLUSTER_DNS_SCOPE_DNS_SCOPE_UNSPECIFIED = 'DNS_SCOPE_UNSPECIFIED';
  
  public const CLUSTER_DNS_SCOPE_CLUSTER_SCOPE = 'CLUSTER_SCOPE';
  
  public const CLUSTER_DNS_SCOPE_VPC_SCOPE = 'VPC_SCOPE';
  
  public $additiveVpcScopeDnsDomain;
  
  public $clusterDns;
  
  public $clusterDnsDomain;
  
  public $clusterDnsScope;

  
  public function setAdditiveVpcScopeDnsDomain($additiveVpcScopeDnsDomain)
  {
    $this->additiveVpcScopeDnsDomain = $additiveVpcScopeDnsDomain;
  }
  
  public function getAdditiveVpcScopeDnsDomain()
  {
    return $this->additiveVpcScopeDnsDomain;
  }
  
  public function setClusterDns($clusterDns)
  {
    $this->clusterDns = $clusterDns;
  }
  
  public function getClusterDns()
  {
    return $this->clusterDns;
  }
  
  public function setClusterDnsDomain($clusterDnsDomain)
  {
    $this->clusterDnsDomain = $clusterDnsDomain;
  }
  
  public function getClusterDnsDomain()
  {
    return $this->clusterDnsDomain;
  }
  
  public function setClusterDnsScope($clusterDnsScope)
  {
    $this->clusterDnsScope = $clusterDnsScope;
  }
  
  public function getClusterDnsScope()
  {
    return $this->clusterDnsScope;
  }
}


class_alias(DNSConfig::class, 'Google_Service_Container_DNSConfig');
