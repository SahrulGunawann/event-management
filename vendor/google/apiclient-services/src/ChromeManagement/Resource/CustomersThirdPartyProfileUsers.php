<?php


namespace Google\Service\ChromeManagement\Resource;

use Google\Service\ChromeManagement\GoogleChromeManagementVersionsV1MoveThirdPartyProfileUserRequest;
use Google\Service\ChromeManagement\GoogleChromeManagementVersionsV1MoveThirdPartyProfileUserResponse;


class CustomersThirdPartyProfileUsers extends \Google\Service\Resource
{
  
  public function move($name, GoogleChromeManagementVersionsV1MoveThirdPartyProfileUserRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('move', [$params], GoogleChromeManagementVersionsV1MoveThirdPartyProfileUserResponse::class);
  }
}


class_alias(CustomersThirdPartyProfileUsers::class, 'Google_Service_ChromeManagement_Resource_CustomersThirdPartyProfileUsers');
