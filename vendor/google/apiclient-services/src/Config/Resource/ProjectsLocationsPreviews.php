<?php


namespace Google\Service\Config\Resource;

use Google\Service\Config\ExportPreviewResultRequest;
use Google\Service\Config\ExportPreviewResultResponse;
use Google\Service\Config\ListPreviewsResponse;
use Google\Service\Config\Operation;
use Google\Service\Config\Preview;


class ProjectsLocationsPreviews extends \Google\Service\Resource
{
  
  public function create($parent, Preview $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Operation::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function export($parent, ExportPreviewResultRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('export', [$params], ExportPreviewResultResponse::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Preview::class);
  }
  
  public function listProjectsLocationsPreviews($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPreviewsResponse::class);
  }
}


class_alias(ProjectsLocationsPreviews::class, 'Google_Service_Config_Resource_ProjectsLocationsPreviews');
