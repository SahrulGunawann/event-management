<?php


namespace Google\Service\AndroidProvisioningPartner\Resource;

use Google\Service\AndroidProvisioningPartner\CustomerListCustomersResponse;


class Customers extends \Google\Service\Resource
{
  
  public function listCustomers($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], CustomerListCustomersResponse::class);
  }
}


class_alias(Customers::class, 'Google_Service_AndroidProvisioningPartner_Resource_Customers');
