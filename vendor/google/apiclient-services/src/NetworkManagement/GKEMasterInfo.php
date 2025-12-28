<?php


namespace Google\Service\NetworkManagement;

class GKEMasterInfo extends \Google\Model
{
  
  public $clusterNetworkUri;
  
  public $clusterUri;
  
  public $dnsEndpoint;
  
  public $externalIp;
  
  public $internalIp;

  
  public function setClusterNetworkUri($clusterNetworkUri)
  {
    $this->clusterNetworkUri = $clusterNetworkUri;
  }
  
  public function getClusterNetworkUri()
  {
    return $this->clusterNetworkUri;
  }
  
  public function setClusterUri($clusterUri)
  {
    $this->clusterUri = $clusterUri;
  }
  
  public function getClusterUri()
  {
    return $this->clusterUri;
  }
  
  public function setDnsEndpoint($dnsEndpoint)
  {
    $this->dnsEndpoint = $dnsEndpoint;
  }
  
  public function getDnsEndpoint()
  {
    return $this->dnsEndpoint;
  }
  
  public function setExternalIp($externalIp)
  {
    $this->externalIp = $externalIp;
  }
  
  public function getExternalIp()
  {
    return $this->externalIp;
  }
  
  public function setInternalIp($internalIp)
  {
    $this->internalIp = $internalIp;
  }
  
  public function getInternalIp()
  {
    return $this->internalIp;
  }
}


class_alias(GKEMasterInfo::class, 'Google_Service_NetworkManagement_GKEMasterInfo');
