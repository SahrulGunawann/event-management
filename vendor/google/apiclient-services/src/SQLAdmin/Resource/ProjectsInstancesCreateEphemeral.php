<?php


namespace Google\Service\SQLAdmin\Resource;

use Google\Service\SQLAdmin\SslCert;
use Google\Service\SQLAdmin\SslCertsCreateEphemeralRequest;


class ProjectsInstancesCreateEphemeral extends \Google\Service\Resource
{
  
  public function create($project, $instance, SslCertsCreateEphemeralRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'instance' => $instance, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], SslCert::class);
  }
}


class_alias(ProjectsInstancesCreateEphemeral::class, 'Google_Service_SQLAdmin_Resource_ProjectsInstancesCreateEphemeral');
