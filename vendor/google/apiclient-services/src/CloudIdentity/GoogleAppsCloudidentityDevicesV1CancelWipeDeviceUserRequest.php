<?php


namespace Google\Service\CloudIdentity;

class GoogleAppsCloudidentityDevicesV1CancelWipeDeviceUserRequest extends \Google\Model
{
  
  public $customer;

  
  public function setCustomer($customer)
  {
    $this->customer = $customer;
  }
  
  public function getCustomer()
  {
    return $this->customer;
  }
}


class_alias(GoogleAppsCloudidentityDevicesV1CancelWipeDeviceUserRequest::class, 'Google_Service_CloudIdentity_GoogleAppsCloudidentityDevicesV1CancelWipeDeviceUserRequest');
