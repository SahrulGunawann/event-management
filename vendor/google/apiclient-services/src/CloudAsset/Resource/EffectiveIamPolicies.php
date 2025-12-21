<?php


namespace Google\Service\CloudAsset\Resource;

use Google\Service\CloudAsset\BatchGetEffectiveIamPoliciesResponse;


class EffectiveIamPolicies extends \Google\Service\Resource
{
  
  public function batchGet($scope, $optParams = [])
  {
    $params = ['scope' => $scope];
    $params = array_merge($params, $optParams);
    return $this->call('batchGet', [$params], BatchGetEffectiveIamPoliciesResponse::class);
  }
}


class_alias(EffectiveIamPolicies::class, 'Google_Service_CloudAsset_Resource_EffectiveIamPolicies');
