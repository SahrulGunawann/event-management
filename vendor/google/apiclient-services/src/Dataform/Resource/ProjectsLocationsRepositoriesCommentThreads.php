<?php


namespace Google\Service\Dataform\Resource;

use Google\Service\Dataform\Policy;
use Google\Service\Dataform\SetIamPolicyRequest;


class ProjectsLocationsRepositoriesCommentThreads extends \Google\Service\Resource
{
  
  public function getIamPolicy($resource, $optParams = [])
  {
    $params = ['resource' => $resource];
    $params = array_merge($params, $optParams);
    return $this->call('getIamPolicy', [$params], Policy::class);
  }
  
  public function setIamPolicy($resource, SetIamPolicyRequest $postBody, $optParams = [])
  {
    $params = ['resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setIamPolicy', [$params], Policy::class);
  }
}


class_alias(ProjectsLocationsRepositoriesCommentThreads::class, 'Google_Service_Dataform_Resource_ProjectsLocationsRepositoriesCommentThreads');
