<?php


namespace Google\Service\AppHub\Resource;

use Google\Service\AppHub\ListServiceProjectAttachmentsResponse;
use Google\Service\AppHub\Operation;
use Google\Service\AppHub\ServiceProjectAttachment;


class ProjectsLocationsServiceProjectAttachments extends \Google\Service\Resource
{
  
  public function create($parent, ServiceProjectAttachment $postBody, $optParams = [])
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
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ServiceProjectAttachment::class);
  }
  
  public function listProjectsLocationsServiceProjectAttachments($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListServiceProjectAttachmentsResponse::class);
  }
}


class_alias(ProjectsLocationsServiceProjectAttachments::class, 'Google_Service_AppHub_Resource_ProjectsLocationsServiceProjectAttachments');
