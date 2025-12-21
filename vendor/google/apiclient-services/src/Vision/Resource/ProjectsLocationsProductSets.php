<?php


namespace Google\Service\Vision\Resource;

use Google\Service\Vision\AddProductToProductSetRequest;
use Google\Service\Vision\ImportProductSetsRequest;
use Google\Service\Vision\ListProductSetsResponse;
use Google\Service\Vision\Operation;
use Google\Service\Vision\ProductSet;
use Google\Service\Vision\RemoveProductFromProductSetRequest;
use Google\Service\Vision\VisionEmpty;


class ProjectsLocationsProductSets extends \Google\Service\Resource
{
  
  public function addProduct($name, AddProductToProductSetRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addProduct', [$params], VisionEmpty::class);
  }
  
  public function create($parent, ProductSet $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], ProductSet::class);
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
    return $this->call('get', [$params], ProductSet::class);
  }
  
  public function import($parent, ImportProductSetsRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('import', [$params], Operation::class);
  }
  
  public function listProjectsLocationsProductSets($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListProductSetsResponse::class);
  }
  
  public function patch($name, ProductSet $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], ProductSet::class);
  }
  
  public function removeProduct($name, RemoveProductFromProductSetRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('removeProduct', [$params], VisionEmpty::class);
  }
}


class_alias(ProjectsLocationsProductSets::class, 'Google_Service_Vision_Resource_ProjectsLocationsProductSets');
