<?php


namespace Google\Service\Transcoder\Resource;

use Google\Service\Transcoder\JobTemplate;
use Google\Service\Transcoder\ListJobTemplatesResponse;
use Google\Service\Transcoder\TranscoderEmpty;


class ProjectsLocationsJobTemplates extends \Google\Service\Resource
{
  
  public function create($parent, JobTemplate $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], JobTemplate::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], TranscoderEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], JobTemplate::class);
  }
  
  public function listProjectsLocationsJobTemplates($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListJobTemplatesResponse::class);
  }
}


class_alias(ProjectsLocationsJobTemplates::class, 'Google_Service_Transcoder_Resource_ProjectsLocationsJobTemplates');
