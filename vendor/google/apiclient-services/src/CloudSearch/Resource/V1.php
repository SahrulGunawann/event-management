<?php


namespace Google\Service\CloudSearch\Resource;

use Google\Service\CloudSearch\InitializeCustomerRequest;
use Google\Service\CloudSearch\Operation;


class V1 extends \Google\Service\Resource
{
  
  public function initializeCustomer(InitializeCustomerRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('initializeCustomer', [$params], Operation::class);
  }
}


class_alias(V1::class, 'Google_Service_CloudSearch_Resource_V1');
