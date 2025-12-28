<?php


namespace Google\Service\BeyondCorp\Resource;

use Google\Service\BeyondCorp\GoogleIamV1TestIamPermissionsRequest;
use Google\Service\BeyondCorp\GoogleIamV1TestIamPermissionsResponse;


class OrganizationsLocationsBeyondcorpGlobalPartnerTenantsProxyConfigs extends \Google\Service\Resource
{
  
  public function testIamPermissions($resource, GoogleIamV1TestIamPermissionsRequest $postBody, $optParams = [])
  {
    $params = ['resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('testIamPermissions', [$params], GoogleIamV1TestIamPermissionsResponse::class);
  }
}


class_alias(OrganizationsLocationsBeyondcorpGlobalPartnerTenantsProxyConfigs::class, 'Google_Service_BeyondCorp_Resource_OrganizationsLocationsBeyondcorpGlobalPartnerTenantsProxyConfigs');
