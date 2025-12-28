<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\DeprecationStatus;
use Google\Service\Compute\GlobalSetLabelsRequest;
use Google\Service\Compute\GlobalSetPolicyRequest;
use Google\Service\Compute\Image;
use Google\Service\Compute\ImageList;
use Google\Service\Compute\Operation;
use Google\Service\Compute\Policy;
use Google\Service\Compute\TestPermissionsRequest;
use Google\Service\Compute\TestPermissionsResponse;


class Images extends \Google\Service\Resource
{
  
  public function delete($project, $image, $optParams = [])
  {
    $params = ['project' => $project, 'image' => $image];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function deprecate($project, $image, DeprecationStatus $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'image' => $image, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('deprecate', [$params], Operation::class);
  }
  
  public function get($project, $image, $optParams = [])
  {
    $params = ['project' => $project, 'image' => $image];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Image::class);
  }
  
  public function getFromFamily($project, $family, $optParams = [])
  {
    $params = ['project' => $project, 'family' => $family];
    $params = array_merge($params, $optParams);
    return $this->call('getFromFamily', [$params], Image::class);
  }
  
  public function getIamPolicy($project, $resource, $optParams = [])
  {
    $params = ['project' => $project, 'resource' => $resource];
    $params = array_merge($params, $optParams);
    return $this->call('getIamPolicy', [$params], Policy::class);
  }
  
  public function insert($project, Image $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listImages($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ImageList::class);
  }
  
  public function patch($project, $image, Image $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'image' => $image, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function setIamPolicy($project, $resource, GlobalSetPolicyRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setIamPolicy', [$params], Policy::class);
  }
  
  public function setLabels($project, $resource, GlobalSetLabelsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setLabels', [$params], Operation::class);
  }
  
  public function testIamPermissions($project, $resource, TestPermissionsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('testIamPermissions', [$params], TestPermissionsResponse::class);
  }
}


class_alias(Images::class, 'Google_Service_Compute_Resource_Images');
