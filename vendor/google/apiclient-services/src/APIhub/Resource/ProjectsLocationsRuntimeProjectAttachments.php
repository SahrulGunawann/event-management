<?php


namespace Google\Service\APIhub\Resource;

use Google\Service\APIhub\ApihubEmpty;
use Google\Service\APIhub\GoogleCloudApihubV1ListRuntimeProjectAttachmentsResponse;
use Google\Service\APIhub\GoogleCloudApihubV1RuntimeProjectAttachment;


class ProjectsLocationsRuntimeProjectAttachments extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudApihubV1RuntimeProjectAttachment $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudApihubV1RuntimeProjectAttachment::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], ApihubEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudApihubV1RuntimeProjectAttachment::class);
  }
  
  public function listProjectsLocationsRuntimeProjectAttachments($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudApihubV1ListRuntimeProjectAttachmentsResponse::class);
  }
}


class_alias(ProjectsLocationsRuntimeProjectAttachments::class, 'Google_Service_APIhub_Resource_ProjectsLocationsRuntimeProjectAttachments');
