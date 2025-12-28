<?php


namespace Google\Service\AndroidProvisioningPartner\Resource;

use Google\Service\AndroidProvisioningPartner\Company;
use Google\Service\AndroidProvisioningPartner\CreateCustomerRequest;
use Google\Service\AndroidProvisioningPartner\ListCustomersResponse;


class PartnersCustomers extends \Google\Service\Resource
{
  
  public function create($parent, CreateCustomerRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Company::class);
  }
  
  public function listPartnersCustomers($partnerId, $optParams = [])
  {
    $params = ['partnerId' => $partnerId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListCustomersResponse::class);
  }
}


class_alias(PartnersCustomers::class, 'Google_Service_AndroidProvisioningPartner_Resource_PartnersCustomers');
