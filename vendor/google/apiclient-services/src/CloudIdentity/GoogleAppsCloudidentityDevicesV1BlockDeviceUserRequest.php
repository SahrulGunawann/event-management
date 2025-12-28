<?php


namespace Google\Service\CloudIdentity;

class GoogleAppsCloudidentityDevicesV1BlockDeviceUserRequest extends \Google\Model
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


class_alias(GoogleAppsCloudidentityDevicesV1BlockDeviceUserRequest::class, 'Google_Service_CloudIdentity_GoogleAppsCloudidentityDevicesV1BlockDeviceUserRequest');
