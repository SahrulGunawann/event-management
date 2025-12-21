<?php


namespace Google\Service\Script\Resource;

use Google\Service\Script\Content;
use Google\Service\Script\CreateProjectRequest;
use Google\Service\Script\Metrics;
use Google\Service\Script\Project;


class Projects extends \Google\Service\Resource
{
  
  public function create(CreateProjectRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Project::class);
  }
  
  public function get($scriptId, $optParams = [])
  {
    $params = ['scriptId' => $scriptId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Project::class);
  }
  
  public function getContent($scriptId, $optParams = [])
  {
    $params = ['scriptId' => $scriptId];
    $params = array_merge($params, $optParams);
    return $this->call('getContent', [$params], Content::class);
  }
  
  public function getMetrics($scriptId, $optParams = [])
  {
    $params = ['scriptId' => $scriptId];
    $params = array_merge($params, $optParams);
    return $this->call('getMetrics', [$params], Metrics::class);
  }
  
  public function updateContent($scriptId, Content $postBody, $optParams = [])
  {
    $params = ['scriptId' => $scriptId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateContent', [$params], Content::class);
  }
}


class_alias(Projects::class, 'Google_Service_Script_Resource_Projects');
