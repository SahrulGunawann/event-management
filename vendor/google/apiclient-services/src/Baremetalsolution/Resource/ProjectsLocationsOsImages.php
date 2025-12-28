<?php


namespace Google\Service\Baremetalsolution\Resource;

use Google\Service\Baremetalsolution\ListOSImagesResponse;
use Google\Service\Baremetalsolution\OSImage;


class ProjectsLocationsOsImages extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], OSImage::class);
  }
  
  public function listProjectsLocationsOsImages($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListOSImagesResponse::class);
  }
}


class_alias(ProjectsLocationsOsImages::class, 'Google_Service_Baremetalsolution_Resource_ProjectsLocationsOsImages');
