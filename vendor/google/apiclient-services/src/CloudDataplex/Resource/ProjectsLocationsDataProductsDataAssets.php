<?php


namespace Google\Service\CloudDataplex\Resource;

use Google\Service\CloudDataplex\GoogleCloudDataplexV1DataAsset;
use Google\Service\CloudDataplex\GoogleCloudDataplexV1ListDataAssetsResponse;
use Google\Service\CloudDataplex\GoogleLongrunningOperation;


class ProjectsLocationsDataProductsDataAssets extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudDataplexV1DataAsset $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleLongrunningOperation::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleLongrunningOperation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudDataplexV1DataAsset::class);
  }
  
  public function listProjectsLocationsDataProductsDataAssets($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudDataplexV1ListDataAssetsResponse::class);
  }
  
  public function patch($name, GoogleCloudDataplexV1DataAsset $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(ProjectsLocationsDataProductsDataAssets::class, 'Google_Service_CloudDataplex_Resource_ProjectsLocationsDataProductsDataAssets');
