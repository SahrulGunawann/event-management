<?php


namespace Google\Service\Sasportal\Resource;

use Google\Service\Sasportal\SasPortalGetPolicyRequest;
use Google\Service\Sasportal\SasPortalPolicy;
use Google\Service\Sasportal\SasPortalSetPolicyRequest;
use Google\Service\Sasportal\SasPortalTestPermissionsRequest;
use Google\Service\Sasportal\SasPortalTestPermissionsResponse;


class Policies extends \Google\Service\Resource
{
  
  public function get(SasPortalGetPolicyRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], SasPortalPolicy::class);
  }
  
  public function set(SasPortalSetPolicyRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('set', [$params], SasPortalPolicy::class);
  }
  
  public function test(SasPortalTestPermissionsRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('test', [$params], SasPortalTestPermissionsResponse::class);
  }
}


class_alias(Policies::class, 'Google_Service_Sasportal_Resource_Policies');
