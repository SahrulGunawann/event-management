<?php


namespace Google\Service\ServiceNetworking;

class SecondaryIpRangeSpec extends \Google\Model
{
  
  public $ipPrefixLength;
  
  public $outsideAllocationPublicIpRange;
  
  public $rangeName;
  
  public $requestedAddress;

  
  public function setIpPrefixLength($ipPrefixLength)
  {
    $this->ipPrefixLength = $ipPrefixLength;
  }
  
  public function getIpPrefixLength()
  {
    return $this->ipPrefixLength;
  }
  
  public function setOutsideAllocationPublicIpRange($outsideAllocationPublicIpRange)
  {
    $this->outsideAllocationPublicIpRange = $outsideAllocationPublicIpRange;
  }
  
  public function getOutsideAllocationPublicIpRange()
  {
    return $this->outsideAllocationPublicIpRange;
  }
  
  public function setRangeName($rangeName)
  {
    $this->rangeName = $rangeName;
  }
  
  public function getRangeName()
  {
    return $this->rangeName;
  }
  
  public function setRequestedAddress($requestedAddress)
  {
    $this->requestedAddress = $requestedAddress;
  }
  
  public function getRequestedAddress()
  {
    return $this->requestedAddress;
  }
}


class_alias(SecondaryIpRangeSpec::class, 'Google_Service_ServiceNetworking_SecondaryIpRangeSpec');
