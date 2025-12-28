<?php


namespace Google\Service\OrgPolicyAPI\Resource;

use Google\Service\OrgPolicyAPI\GoogleCloudOrgpolicyV2ListConstraintsResponse;


class FoldersConstraints extends \Google\Service\Resource
{
  
  public function listFoldersConstraints($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudOrgpolicyV2ListConstraintsResponse::class);
  }
}


class_alias(FoldersConstraints::class, 'Google_Service_OrgPolicyAPI_Resource_FoldersConstraints');
