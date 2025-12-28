<?php


namespace Google\Service\DataPortability\Resource;

use Google\Service\DataPortability\CheckAccessTypeRequest;
use Google\Service\DataPortability\CheckAccessTypeResponse;


class AccessType extends \Google\Service\Resource
{
  
  public function check(CheckAccessTypeRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('check', [$params], CheckAccessTypeResponse::class);
  }
}


class_alias(AccessType::class, 'Google_Service_DataPortability_Resource_AccessType');
