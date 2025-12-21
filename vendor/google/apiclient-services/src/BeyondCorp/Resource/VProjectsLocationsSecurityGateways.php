<?php


namespace Google\Service\BeyondCorp\Resource;

use Google\Service\BeyondCorp\GoogleIamV1Policy;
use Google\Service\BeyondCorp\GoogleIamV1SetIamPolicyRequest;


class VProjectsLocationsSecurityGateways extends \Google\Service\Resource
{
  
  public function setIamPolicy($resource, GoogleIamV1SetIamPolicyRequest $postBody, $optParams = [])
  {
    $params = ['resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setIamPolicy', [$params], GoogleIamV1Policy::class);
  }
}


class_alias(VProjectsLocationsSecurityGateways::class, 'Google_Service_BeyondCorp_Resource_VProjectsLocationsSecurityGateways');
