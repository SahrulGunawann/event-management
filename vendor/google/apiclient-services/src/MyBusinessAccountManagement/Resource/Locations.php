<?php


namespace Google\Service\MyBusinessAccountManagement\Resource;

use Google\Service\MyBusinessAccountManagement\MybusinessaccountmanagementEmpty;
use Google\Service\MyBusinessAccountManagement\TransferLocationRequest;


class Locations extends \Google\Service\Resource
{
  
  public function transfer($name, TransferLocationRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('transfer', [$params], MybusinessaccountmanagementEmpty::class);
  }
}


class_alias(Locations::class, 'Google_Service_MyBusinessAccountManagement_Resource_Locations');
