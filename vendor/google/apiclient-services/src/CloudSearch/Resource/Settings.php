<?php


namespace Google\Service\CloudSearch\Resource;

use Google\Service\CloudSearch\CustomerSettings;
use Google\Service\CloudSearch\Operation;


class Settings extends \Google\Service\Resource
{
  
  public function getCustomer($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('getCustomer', [$params], CustomerSettings::class);
  }
  
  public function updateCustomer(CustomerSettings $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateCustomer', [$params], Operation::class);
  }
}


class_alias(Settings::class, 'Google_Service_CloudSearch_Resource_Settings');
