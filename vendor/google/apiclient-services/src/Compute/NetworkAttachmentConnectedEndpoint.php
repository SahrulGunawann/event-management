<?php


namespace Google\Service\Compute;

class NetworkAttachmentConnectedEndpoint extends \Google\Collection
{
  
  public const STATUS_ACCEPTED = 'ACCEPTED';
  
  public const STATUS_CLOSED = 'CLOSED';
  
  public const STATUS_NEEDS_ATTENTION = 'NEEDS_ATTENTION';
  
  public const STATUS_PENDING = 'PENDING';
  
  public const STATUS_REJECTED = 'REJECTED';
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  protected $collection_key = 'secondaryIpCidrRanges';
  
  public $ipAddress;
  
  public $ipv6Address;
  
  public $projectIdOrNum;
  
  public $secondaryIpCidrRanges;
  
  public $status;
  
  public $subnetwork;
  
  public $subnetworkCidrRange;

  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setIpv6Address($ipv6Address)
  {
    $this->ipv6Address = $ipv6Address;
  }
  
  public function getIpv6Address()
  {
    return $this->ipv6Address;
  }
  
  public function setProjectIdOrNum($projectIdOrNum)
  {
    $this->projectIdOrNum = $projectIdOrNum;
  }
  
  public function getProjectIdOrNum()
  {
    return $this->projectIdOrNum;
  }
  
  public function setSecondaryIpCidrRanges($secondaryIpCidrRanges)
  {
    $this->secondaryIpCidrRanges = $secondaryIpCidrRanges;
  }
  
  public function getSecondaryIpCidrRanges()
  {
    return $this->secondaryIpCidrRanges;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setSubnetwork($subnetwork)
  {
    $this->subnetwork = $subnetwork;
  }
  
  public function getSubnetwork()
  {
    return $this->subnetwork;
  }
  
  public function setSubnetworkCidrRange($subnetworkCidrRange)
  {
    $this->subnetworkCidrRange = $subnetworkCidrRange;
  }
  
  public function getSubnetworkCidrRange()
  {
    return $this->subnetworkCidrRange;
  }
}


class_alias(NetworkAttachmentConnectedEndpoint::class, 'Google_Service_Compute_NetworkAttachmentConnectedEndpoint');
