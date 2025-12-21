<?php


namespace Google\Service\ServiceNetworking;

class RangeReservation extends \Google\Collection
{
  protected $collection_key = 'subnetworkCandidates';
  
  public $ipPrefixLength;
  
  public $requestedRanges;
  
  public $secondaryRangeIpPrefixLengths;
  protected $subnetworkCandidatesType = Subnetwork::class;
  protected $subnetworkCandidatesDataType = 'array';

  
  public function setIpPrefixLength($ipPrefixLength)
  {
    $this->ipPrefixLength = $ipPrefixLength;
  }
  
  public function getIpPrefixLength()
  {
    return $this->ipPrefixLength;
  }
  
  public function setRequestedRanges($requestedRanges)
  {
    $this->requestedRanges = $requestedRanges;
  }
  
  public function getRequestedRanges()
  {
    return $this->requestedRanges;
  }
  
  public function setSecondaryRangeIpPrefixLengths($secondaryRangeIpPrefixLengths)
  {
    $this->secondaryRangeIpPrefixLengths = $secondaryRangeIpPrefixLengths;
  }
  
  public function getSecondaryRangeIpPrefixLengths()
  {
    return $this->secondaryRangeIpPrefixLengths;
  }
  
  public function setSubnetworkCandidates($subnetworkCandidates)
  {
    $this->subnetworkCandidates = $subnetworkCandidates;
  }
  
  public function getSubnetworkCandidates()
  {
    return $this->subnetworkCandidates;
  }
}


class_alias(RangeReservation::class, 'Google_Service_ServiceNetworking_RangeReservation');
