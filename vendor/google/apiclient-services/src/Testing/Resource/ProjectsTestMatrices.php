<?php


namespace Google\Service\Testing\Resource;

use Google\Service\Testing\CancelTestMatrixResponse;
use Google\Service\Testing\TestMatrix;


class ProjectsTestMatrices extends \Google\Service\Resource
{
  
  public function cancel($projectId, $testMatrixId, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'testMatrixId' => $testMatrixId];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], CancelTestMatrixResponse::class);
  }
  
  public function create($projectId, TestMatrix $postBody, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], TestMatrix::class);
  }
  
  public function get($projectId, $testMatrixId, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'testMatrixId' => $testMatrixId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TestMatrix::class);
  }
}


class_alias(ProjectsTestMatrices::class, 'Google_Service_Testing_Resource_ProjectsTestMatrices');
