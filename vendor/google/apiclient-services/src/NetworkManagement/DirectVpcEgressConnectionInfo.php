<?php


namespace Google\Service\NetworkManagement;

class DirectVpcEgressConnectionInfo extends \Google\Model
{
  
  public $networkUri;
  
  public $region;
  
  public $selectedIpAddress;
  
  public $selectedIpRange;
  
  public $subnetworkUri;

  
  public function setNetworkUri($networkUri)
  {
    $this->networkUri = $networkUri;
  }
  
  public function getNetworkUri()
  {
    return $this->networkUri;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setSelectedIpAddress($selectedIpAddress)
  {
    $this->selectedIpAddress = $selectedIpAddress;
  }
  
  public function getSelectedIpAddress()
  {
    return $this->selectedIpAddress;
  }
  
  public function setSelectedIpRange($selectedIpRange)
  {
    $this->selectedIpRange = $selectedIpRange;
  }
  
  public function getSelectedIpRange()
  {
    return $this->selectedIpRange;
  }
  
  public function setSubnetworkUri($subnetworkUri)
  {
    $this->subnetworkUri = $subnetworkUri;
  }
  
  public function getSubnetworkUri()
  {
    return $this->subnetworkUri;
  }
}


class_alias(DirectVpcEgressConnectionInfo::class, 'Google_Service_NetworkManagement_DirectVpcEgressConnectionInfo');
