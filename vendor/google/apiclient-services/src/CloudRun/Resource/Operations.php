<?php


namespace Google\Service\CloudRun\Resource;

use Google\Service\CloudRun\GoogleLongrunningCancelOperationRequest;
use Google\Service\CloudRun\RunEmpty;


class Operations extends \Google\Service\Resource
{
  
  public function cancel($name, GoogleLongrunningCancelOperationRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], RunEmpty::class);
  }
}


class_alias(Operations::class, 'Google_Service_CloudRun_Resource_Operations');
