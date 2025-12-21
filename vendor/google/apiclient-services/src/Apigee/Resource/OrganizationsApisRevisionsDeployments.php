<?php


namespace Google\Service\Apigee\Resource;

use Google\Service\Apigee\GoogleCloudApigeeV1ListDeploymentsResponse;


class OrganizationsApisRevisionsDeployments extends \Google\Service\Resource
{
  
  public function listOrganizationsApisRevisionsDeployments($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudApigeeV1ListDeploymentsResponse::class);
  }
}


class_alias(OrganizationsApisRevisionsDeployments::class, 'Google_Service_Apigee_Resource_OrganizationsApisRevisionsDeployments');
