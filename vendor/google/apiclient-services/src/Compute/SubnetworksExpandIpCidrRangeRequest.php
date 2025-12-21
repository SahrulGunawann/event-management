<?php


namespace Google\Service\Compute;

class SubnetworksExpandIpCidrRangeRequest extends \Google\Model
{
  
  public $ipCidrRange;

  
  public function setIpCidrRange($ipCidrRange)
  {
    $this->ipCidrRange = $ipCidrRange;
  }
  
  public function getIpCidrRange()
  {
    return $this->ipCidrRange;
  }
}


class_alias(SubnetworksExpandIpCidrRangeRequest::class, 'Google_Service_Compute_SubnetworksExpandIpCidrRangeRequest');
