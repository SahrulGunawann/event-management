<?php


namespace Google\Service\CloudLifeSciences\Resource;

use Google\Service\CloudLifeSciences\Operation;
use Google\Service\CloudLifeSciences\RunPipelineRequest;


class ProjectsLocationsPipelines extends \Google\Service\Resource
{
  
  public function run($parent, RunPipelineRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('run', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsPipelines::class, 'Google_Service_CloudLifeSciences_Resource_ProjectsLocationsPipelines');
