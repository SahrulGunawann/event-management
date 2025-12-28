<?php


namespace Google\Service\ChromeManagement\Resource;

use Google\Service\ChromeManagement\GoogleChromeManagementV1AppDetails;


class CustomersAppsAndroid extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleChromeManagementV1AppDetails::class);
  }
}


class_alias(CustomersAppsAndroid::class, 'Google_Service_ChromeManagement_Resource_CustomersAppsAndroid');
