<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1BatchReadTensorboardTimeSeriesDataResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListTensorboardsResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ReadTensorboardSizeResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ReadTensorboardUsageResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1Tensorboard;
use Google\Service\Aiplatform\GoogleLongrunningOperation;


class ProjectsLocationsTensorboards extends \Google\Service\Resource
{
  
  public function batchRead($tensorboard, $optParams = [])
  {
    $params = ['tensorboard' => $tensorboard];
    $params = array_merge($params, $optParams);
    return $this->call('batchRead', [$params], GoogleCloudAiplatformV1BatchReadTensorboardTimeSeriesDataResponse::class);
  }
  
  public function create($parent, GoogleCloudAiplatformV1Tensorboard $postBody, $optParams = [])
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
    return $this->call('get', [$params], GoogleCloudAiplatformV1Tensorboard::class);
  }
  
  public function listProjectsLocationsTensorboards($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListTensorboardsResponse::class);
  }
  
  public function patch($name, GoogleCloudAiplatformV1Tensorboard $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleLongrunningOperation::class);
  }
  
  public function readSize($tensorboard, $optParams = [])
  {
    $params = ['tensorboard' => $tensorboard];
    $params = array_merge($params, $optParams);
    return $this->call('readSize', [$params], GoogleCloudAiplatformV1ReadTensorboardSizeResponse::class);
  }
  
  public function readUsage($tensorboard, $optParams = [])
  {
    $params = ['tensorboard' => $tensorboard];
    $params = array_merge($params, $optParams);
    return $this->call('readUsage', [$params], GoogleCloudAiplatformV1ReadTensorboardUsageResponse::class);
  }
}


class_alias(ProjectsLocationsTensorboards::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsTensorboards');
