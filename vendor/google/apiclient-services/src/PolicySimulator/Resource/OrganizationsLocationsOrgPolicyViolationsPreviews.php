<?php


namespace Google\Service\PolicySimulator\Resource;

use Google\Service\PolicySimulator\GoogleCloudPolicysimulatorV1ListOrgPolicyViolationsPreviewsResponse;
use Google\Service\PolicySimulator\GoogleCloudPolicysimulatorV1OrgPolicyViolationsPreview;
use Google\Service\PolicySimulator\GoogleLongrunningOperation;


class OrganizationsLocationsOrgPolicyViolationsPreviews extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudPolicysimulatorV1OrgPolicyViolationsPreview $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleLongrunningOperation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudPolicysimulatorV1OrgPolicyViolationsPreview::class);
  }
  
  public function listOrganizationsLocationsOrgPolicyViolationsPreviews($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudPolicysimulatorV1ListOrgPolicyViolationsPreviewsResponse::class);
  }
}


class_alias(OrganizationsLocationsOrgPolicyViolationsPreviews::class, 'Google_Service_PolicySimulator_Resource_OrganizationsLocationsOrgPolicyViolationsPreviews');
