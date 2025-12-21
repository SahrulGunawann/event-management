<?php


namespace Google\Service\CloudRetail\Resource;

use Google\Service\CloudRetail\GoogleCloudRetailV2ListModelsResponse;
use Google\Service\CloudRetail\GoogleCloudRetailV2Model;
use Google\Service\CloudRetail\GoogleCloudRetailV2PauseModelRequest;
use Google\Service\CloudRetail\GoogleCloudRetailV2ResumeModelRequest;
use Google\Service\CloudRetail\GoogleCloudRetailV2TuneModelRequest;
use Google\Service\CloudRetail\GoogleLongrunningOperation;
use Google\Service\CloudRetail\GoogleProtobufEmpty;


class ProjectsLocationsCatalogsModels extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudRetailV2Model $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleLongrunningOperation::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleProtobufEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudRetailV2Model::class);
  }
  
  public function listProjectsLocationsCatalogsModels($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudRetailV2ListModelsResponse::class);
  }
  
  public function patch($name, GoogleCloudRetailV2Model $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudRetailV2Model::class);
  }
  
  public function pause($name, GoogleCloudRetailV2PauseModelRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('pause', [$params], GoogleCloudRetailV2Model::class);
  }
  
  public function resume($name, GoogleCloudRetailV2ResumeModelRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('resume', [$params], GoogleCloudRetailV2Model::class);
  }
  
  public function tune($name, GoogleCloudRetailV2TuneModelRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('tune', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(ProjectsLocationsCatalogsModels::class, 'Google_Service_CloudRetail_Resource_ProjectsLocationsCatalogsModels');
