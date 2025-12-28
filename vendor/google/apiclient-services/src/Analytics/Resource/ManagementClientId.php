<?php


namespace Google\Service\Analytics\Resource;

use Google\Service\Analytics\HashClientIdRequest;
use Google\Service\Analytics\HashClientIdResponse;


class ManagementClientId extends \Google\Service\Resource
{
  
  public function hashClientId(HashClientIdRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('hashClientId', [$params], HashClientIdResponse::class);
  }
}


class_alias(ManagementClientId::class, 'Google_Service_Analytics_Resource_ManagementClientId');
