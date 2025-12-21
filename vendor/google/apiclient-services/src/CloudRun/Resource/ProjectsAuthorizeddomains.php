<?php


namespace Google\Service\CloudRun\Resource;

use Google\Service\CloudRun\ListAuthorizedDomainsResponse;


class ProjectsAuthorizeddomains extends \Google\Service\Resource
{
  
  public function listProjectsAuthorizeddomains($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAuthorizedDomainsResponse::class);
  }
}


class_alias(ProjectsAuthorizeddomains::class, 'Google_Service_CloudRun_Resource_ProjectsAuthorizeddomains');
