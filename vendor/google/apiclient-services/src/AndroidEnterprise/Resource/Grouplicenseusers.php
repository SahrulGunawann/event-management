<?php


namespace Google\Service\AndroidEnterprise\Resource;

use Google\Service\AndroidEnterprise\GroupLicenseUsersListResponse;


class Grouplicenseusers extends \Google\Service\Resource
{
  
  public function listGrouplicenseusers($enterpriseId, $groupLicenseId, $optParams = [])
  {
    $params = ['enterpriseId' => $enterpriseId, 'groupLicenseId' => $groupLicenseId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GroupLicenseUsersListResponse::class);
  }
}


class_alias(Grouplicenseusers::class, 'Google_Service_AndroidEnterprise_Resource_Grouplicenseusers');
