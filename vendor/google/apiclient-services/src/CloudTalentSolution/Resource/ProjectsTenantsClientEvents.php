<?php


namespace Google\Service\CloudTalentSolution\Resource;

use Google\Service\CloudTalentSolution\ClientEvent;


class ProjectsTenantsClientEvents extends \Google\Service\Resource
{
  
  public function create($parent, ClientEvent $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], ClientEvent::class);
  }
}


class_alias(ProjectsTenantsClientEvents::class, 'Google_Service_CloudTalentSolution_Resource_ProjectsTenantsClientEvents');
