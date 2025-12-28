<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\LicenseCode;
use Google\Service\Compute\TestPermissionsRequest;
use Google\Service\Compute\TestPermissionsResponse;


class LicenseCodes extends \Google\Service\Resource
{
  
  public function get($project, $licenseCode, $optParams = [])
  {
    $params = ['project' => $project, 'licenseCode' => $licenseCode];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], LicenseCode::class);
  }
  
  public function testIamPermissions($project, $resource, TestPermissionsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('testIamPermissions', [$params], TestPermissionsResponse::class);
  }
}


class_alias(LicenseCodes::class, 'Google_Service_Compute_Resource_LicenseCodes');
