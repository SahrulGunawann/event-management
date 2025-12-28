<?php


namespace Google\Service\Apigee\Resource;

use Google\Service\Apigee\GoogleCloudApigeeV1ComputeEnvironmentScoresRequest;
use Google\Service\Apigee\GoogleCloudApigeeV1ComputeEnvironmentScoresResponse;
use Google\Service\Apigee\GoogleCloudApigeeV1SecurityProfileEnvironmentAssociation;
use Google\Service\Apigee\GoogleProtobufEmpty;


class OrganizationsSecurityProfilesEnvironments extends \Google\Service\Resource
{
  
  public function computeEnvironmentScores($profileEnvironment, GoogleCloudApigeeV1ComputeEnvironmentScoresRequest $postBody, $optParams = [])
  {
    $params = ['profileEnvironment' => $profileEnvironment, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('computeEnvironmentScores', [$params], GoogleCloudApigeeV1ComputeEnvironmentScoresResponse::class);
  }
  
  public function create($parent, GoogleCloudApigeeV1SecurityProfileEnvironmentAssociation $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudApigeeV1SecurityProfileEnvironmentAssociation::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleProtobufEmpty::class);
  }
}


class_alias(OrganizationsSecurityProfilesEnvironments::class, 'Google_Service_Apigee_Resource_OrganizationsSecurityProfilesEnvironments');
