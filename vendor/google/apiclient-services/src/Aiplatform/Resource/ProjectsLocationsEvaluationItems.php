<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1EvaluationItem;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListEvaluationItemsResponse;
use Google\Service\Aiplatform\GoogleLongrunningOperation;


class ProjectsLocationsEvaluationItems extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudAiplatformV1EvaluationItem $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudAiplatformV1EvaluationItem::class);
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
    return $this->call('get', [$params], GoogleCloudAiplatformV1EvaluationItem::class);
  }
  
  public function listProjectsLocationsEvaluationItems($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListEvaluationItemsResponse::class);
  }
}


class_alias(ProjectsLocationsEvaluationItems::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsEvaluationItems');
