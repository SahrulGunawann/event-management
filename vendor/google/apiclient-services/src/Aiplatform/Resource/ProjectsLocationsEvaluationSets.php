<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1EvaluationSet;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListEvaluationSetsResponse;
use Google\Service\Aiplatform\GoogleLongrunningOperation;


class ProjectsLocationsEvaluationSets extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudAiplatformV1EvaluationSet $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudAiplatformV1EvaluationSet::class);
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
    return $this->call('get', [$params], GoogleCloudAiplatformV1EvaluationSet::class);
  }
  
  public function listProjectsLocationsEvaluationSets($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListEvaluationSetsResponse::class);
  }
  
  public function patch($name, GoogleCloudAiplatformV1EvaluationSet $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudAiplatformV1EvaluationSet::class);
  }
}


class_alias(ProjectsLocationsEvaluationSets::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsEvaluationSets');
