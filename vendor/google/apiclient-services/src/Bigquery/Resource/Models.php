<?php


namespace Google\Service\Bigquery\Resource;

use Google\Service\Bigquery\ListModelsResponse;
use Google\Service\Bigquery\Model;


class Models extends \Google\Service\Resource
{
  
  public function delete($projectId, $datasetId, $modelId, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'datasetId' => $datasetId, 'modelId' => $modelId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($projectId, $datasetId, $modelId, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'datasetId' => $datasetId, 'modelId' => $modelId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Model::class);
  }
  
  public function listModels($projectId, $datasetId, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'datasetId' => $datasetId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListModelsResponse::class);
  }
  
  public function patch($projectId, $datasetId, $modelId, Model $postBody, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'datasetId' => $datasetId, 'modelId' => $modelId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Model::class);
  }
}


class_alias(Models::class, 'Google_Service_Bigquery_Resource_Models');
