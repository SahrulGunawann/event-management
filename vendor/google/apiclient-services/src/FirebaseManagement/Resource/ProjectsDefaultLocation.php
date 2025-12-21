<?php


namespace Google\Service\FirebaseManagement\Resource;

use Google\Service\FirebaseManagement\FinalizeDefaultLocationRequest;
use Google\Service\FirebaseManagement\Operation;


class ProjectsDefaultLocation extends \Google\Service\Resource
{
  
  public function finalize($parent, FinalizeDefaultLocationRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('finalize', [$params], Operation::class);
  }
}


class_alias(ProjectsDefaultLocation::class, 'Google_Service_FirebaseManagement_Resource_ProjectsDefaultLocation');
