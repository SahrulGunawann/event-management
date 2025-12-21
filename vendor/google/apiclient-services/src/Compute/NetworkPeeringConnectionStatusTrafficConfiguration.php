<?php


namespace Google\Service\Compute;

class NetworkPeeringConnectionStatusTrafficConfiguration extends \Google\Model
{
  
  public const STACK_TYPE_IPV4_IPV6 = 'IPV4_IPV6';
  
  public const STACK_TYPE_IPV4_ONLY = 'IPV4_ONLY';
  
  public $exportCustomRoutesToPeer;
  
  public $exportSubnetRoutesWithPublicIpToPeer;
  
  public $importCustomRoutesFromPeer;
  
  public $importSubnetRoutesWithPublicIpFromPeer;
  
  public $stackType;

  
  public function setExportCustomRoutesToPeer($exportCustomRoutesToPeer)
  {
    $this->exportCustomRoutesToPeer = $exportCustomRoutesToPeer;
  }
  
  public function getExportCustomRoutesToPeer()
  {
    return $this->exportCustomRoutesToPeer;
  }
  
  public function setExportSubnetRoutesWithPublicIpToPeer($exportSubnetRoutesWithPublicIpToPeer)
  {
    $this->exportSubnetRoutesWithPublicIpToPeer = $exportSubnetRoutesWithPublicIpToPeer;
  }
  
  public function getExportSubnetRoutesWithPublicIpToPeer()
  {
    return $this->exportSubnetRoutesWithPublicIpToPeer;
  }
  
  public function setImportCustomRoutesFromPeer($importCustomRoutesFromPeer)
  {
    $this->importCustomRoutesFromPeer = $importCustomRoutesFromPeer;
  }
  
  public function getImportCustomRoutesFromPeer()
  {
    return $this->importCustomRoutesFromPeer;
  }
  
  public function setImportSubnetRoutesWithPublicIpFromPeer($importSubnetRoutesWithPublicIpFromPeer)
  {
    $this->importSubnetRoutesWithPublicIpFromPeer = $importSubnetRoutesWithPublicIpFromPeer;
  }
  
  public function getImportSubnetRoutesWithPublicIpFromPeer()
  {
    return $this->importSubnetRoutesWithPublicIpFromPeer;
  }
  
  public function setStackType($stackType)
  {
    $this->stackType = $stackType;
  }
  
  public function getStackType()
  {
    return $this->stackType;
  }
}


class_alias(NetworkPeeringConnectionStatusTrafficConfiguration::class, 'Google_Service_Compute_NetworkPeeringConnectionStatusTrafficConfiguration');
