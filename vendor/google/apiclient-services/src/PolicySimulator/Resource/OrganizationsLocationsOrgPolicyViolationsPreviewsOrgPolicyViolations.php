<?php


namespace Google\Service\PolicySimulator\Resource;

use Google\Service\PolicySimulator\GoogleCloudPolicysimulatorV1ListOrgPolicyViolationsResponse;


class OrganizationsLocationsOrgPolicyViolationsPreviewsOrgPolicyViolations extends \Google\Service\Resource
{
  
  public function listOrganizationsLocationsOrgPolicyViolationsPreviewsOrgPolicyViolations($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudPolicysimulatorV1ListOrgPolicyViolationsResponse::class);
  }
}


class_alias(OrganizationsLocationsOrgPolicyViolationsPreviewsOrgPolicyViolations::class, 'Google_Service_PolicySimulator_Resource_OrganizationsLocationsOrgPolicyViolationsPreviewsOrgPolicyViolations');
