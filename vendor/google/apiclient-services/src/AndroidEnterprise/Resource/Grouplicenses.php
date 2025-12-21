<?php


namespace Google\Service\AndroidEnterprise\Resource;

use Google\Service\AndroidEnterprise\GroupLicense;
use Google\Service\AndroidEnterprise\GroupLicensesListResponse;


class Grouplicenses extends \Google\Service\Resource
{
  
  public function get($enterpriseId, $groupLicenseId, $optParams = [])
  {
    $params = ['enterpriseId' => $enterpriseId, 'groupLicenseId' => $groupLicenseId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GroupLicense::class);
  }
  
  public function listGrouplicenses($enterpriseId, $optParams = [])
  {
    $params = ['enterpriseId' => $enterpriseId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GroupLicensesListResponse::class);
  }
}


class_alias(Grouplicenses::class, 'Google_Service_AndroidEnterprise_Resource_Grouplicenses');
