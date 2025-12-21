<?php


namespace Google\Service\Vision\Resource;

use Google\Service\Vision\ListReferenceImagesResponse;
use Google\Service\Vision\ReferenceImage;
use Google\Service\Vision\VisionEmpty;


class ProjectsLocationsProductsReferenceImages extends \Google\Service\Resource
{
  
  public function create($parent, ReferenceImage $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], ReferenceImage::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], VisionEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ReferenceImage::class);
  }
  
  public function listProjectsLocationsProductsReferenceImages($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListReferenceImagesResponse::class);
  }
}


class_alias(ProjectsLocationsProductsReferenceImages::class, 'Google_Service_Vision_Resource_ProjectsLocationsProductsReferenceImages');
