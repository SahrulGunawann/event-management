<?php


namespace Google\Service\DataManager\Resource;

use Google\Service\DataManager\RetrieveRequestStatusResponse;


class RequestStatus extends \Google\Service\Resource
{
  
  public function retrieve($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('retrieve', [$params], RetrieveRequestStatusResponse::class);
  }
}


class_alias(RequestStatus::class, 'Google_Service_DataManager_Resource_RequestStatus');
