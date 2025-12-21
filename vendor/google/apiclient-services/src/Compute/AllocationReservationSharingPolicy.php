<?php


namespace Google\Service\Compute;

class AllocationReservationSharingPolicy extends \Google\Model
{
  
  public const SERVICE_SHARE_TYPE_ALLOW_ALL = 'ALLOW_ALL';
  
  public const SERVICE_SHARE_TYPE_DISALLOW_ALL = 'DISALLOW_ALL';
  public const SERVICE_SHARE_TYPE_SERVICE_SHARE_TYPE_UNSPECIFIED = 'SERVICE_SHARE_TYPE_UNSPECIFIED';
  
  public $serviceShareType;

  
  public function setServiceShareType($serviceShareType)
  {
    $this->serviceShareType = $serviceShareType;
  }
  
  public function getServiceShareType()
  {
    return $this->serviceShareType;
  }
}


class_alias(AllocationReservationSharingPolicy::class, 'Google_Service_Compute_AllocationReservationSharingPolicy');
