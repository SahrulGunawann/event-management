<?php


namespace Google\Service\Apigee\Resource;

use Google\Service\Apigee\GoogleCloudApigeeV1ProvisionOrganizationRequest;
use Google\Service\Apigee\GoogleLongrunningOperation;


class Projects extends \Google\Service\Resource
{
  
  public function provisionOrganization($project, GoogleCloudApigeeV1ProvisionOrganizationRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('provisionOrganization', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(Projects::class, 'Google_Service_Apigee_Resource_Projects');
