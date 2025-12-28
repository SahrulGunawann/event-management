<?php


namespace Google\Service\SASPortalTesting\Resource;

use Google\Service\SASPortalTesting\SasPortalGetPolicyRequest;
use Google\Service\SASPortalTesting\SasPortalPolicy;
use Google\Service\SASPortalTesting\SasPortalSetPolicyRequest;
use Google\Service\SASPortalTesting\SasPortalTestPermissionsRequest;
use Google\Service\SASPortalTesting\SasPortalTestPermissionsResponse;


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


class_alias(Policies::class, 'Google_Service_SASPortalTesting_Resource_Policies');
