<?php


namespace Google\Service\Iam\Resource;

use Google\Service\Iam\QueryTestablePermissionsRequest;
use Google\Service\Iam\QueryTestablePermissionsResponse;


class Permissions extends \Google\Service\Resource
{
  
  public function queryTestablePermissions(QueryTestablePermissionsRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('queryTestablePermissions', [$params], QueryTestablePermissionsResponse::class);
  }
}


class_alias(Permissions::class, 'Google_Service_Iam_Resource_Permissions');
