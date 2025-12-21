<?php


namespace Google\Service\CloudIAP\Resource;

use Google\Service\CloudIAP\Brand;
use Google\Service\CloudIAP\ListBrandsResponse;


class ProjectsBrands extends \Google\Service\Resource
{
  
  public function create($parent, Brand $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Brand::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Brand::class);
  }
  
  public function listProjectsBrands($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListBrandsResponse::class);
  }
}


class_alias(ProjectsBrands::class, 'Google_Service_CloudIAP_Resource_ProjectsBrands');
