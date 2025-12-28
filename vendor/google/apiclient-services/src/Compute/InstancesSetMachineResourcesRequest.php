<?php


namespace Google\Service\Compute;

class InstancesSetMachineResourcesRequest extends \Google\Collection
{
  protected $collection_key = 'guestAccelerators';
  protected $guestAcceleratorsType = AcceleratorConfig::class;
  protected $guestAcceleratorsDataType = 'array';

  
  public function setGuestAccelerators($guestAccelerators)
  {
    $this->guestAccelerators = $guestAccelerators;
  }
  
  public function getGuestAccelerators()
  {
    return $this->guestAccelerators;
  }
}


class_alias(InstancesSetMachineResourcesRequest::class, 'Google_Service_Compute_InstancesSetMachineResourcesRequest');
