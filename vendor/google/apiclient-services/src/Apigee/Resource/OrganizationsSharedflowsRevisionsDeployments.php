<?php


namespace Google\Service\Apigee\Resource;

use Google\Service\Apigee\GoogleCloudApigeeV1ListDeploymentsResponse;


class OrganizationsSharedflowsRevisionsDeployments extends \Google\Service\Resource
{
  
  public function listOrganizationsSharedflowsRevisionsDeployments($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudApigeeV1ListDeploymentsResponse::class);
  }
}


class_alias(OrganizationsSharedflowsRevisionsDeployments::class, 'Google_Service_Apigee_Resource_OrganizationsSharedflowsRevisionsDeployments');
