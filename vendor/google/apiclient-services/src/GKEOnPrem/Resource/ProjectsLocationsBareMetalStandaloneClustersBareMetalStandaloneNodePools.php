<?php


namespace Google\Service\GKEOnPrem\Resource;

use Google\Service\GKEOnPrem\EnrollBareMetalStandaloneNodePoolRequest;
use Google\Service\GKEOnPrem\Operation;


class ProjectsLocationsBareMetalStandaloneClustersBareMetalStandaloneNodePools extends \Google\Service\Resource
{
  
  public function enroll($parent, EnrollBareMetalStandaloneNodePoolRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('enroll', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsBareMetalStandaloneClustersBareMetalStandaloneNodePools::class, 'Google_Service_GKEOnPrem_Resource_ProjectsLocationsBareMetalStandaloneClustersBareMetalStandaloneNodePools');
