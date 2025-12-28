<?php


namespace Google\Service\TrafficDirectorService\Resource;

use Google\Service\TrafficDirectorService\ClientStatusRequest;
use Google\Service\TrafficDirectorService\ClientStatusResponse;


class Discovery extends \Google\Service\Resource
{
  
  public function client_status(ClientStatusRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('client_status', [$params], ClientStatusResponse::class);
  }
}


class_alias(Discovery::class, 'Google_Service_TrafficDirectorService_Resource_Discovery');
