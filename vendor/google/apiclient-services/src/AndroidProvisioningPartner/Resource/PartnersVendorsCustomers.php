<?php


namespace Google\Service\AndroidProvisioningPartner\Resource;

use Google\Service\AndroidProvisioningPartner\ListVendorCustomersResponse;


class PartnersVendorsCustomers extends \Google\Service\Resource
{
  
  public function listPartnersVendorsCustomers($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListVendorCustomersResponse::class);
  }
}


class_alias(PartnersVendorsCustomers::class, 'Google_Service_AndroidProvisioningPartner_Resource_PartnersVendorsCustomers');
