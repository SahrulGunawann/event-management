<?php


namespace Google\Service\Bigquery\Resource;

use Google\Service\Bigquery\BatchDeleteRowAccessPoliciesRequest;
use Google\Service\Bigquery\GetIamPolicyRequest;
use Google\Service\Bigquery\ListRowAccessPoliciesResponse;
use Google\Service\Bigquery\Policy;
use Google\Service\Bigquery\RowAccessPolicy;
use Google\Service\Bigquery\TestIamPermissionsRequest;
use Google\Service\Bigquery\TestIamPermissionsResponse;


class RowAccessPolicies extends \Google\Service\Resource
{
  
  public function batchDelete($projectId, $datasetId, $tableId, BatchDeleteRowAccessPoliciesRequest $postBody, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'datasetId' => $datasetId, 'tableId' => $tableId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchDelete', [$params]);
  }
  
  public function delete($projectId, $datasetId, $tableId, $policyId, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'datasetId' => $datasetId, 'tableId' => $tableId, 'policyId' => $policyId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($projectId, $datasetId, $tableId, $policyId, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'datasetId' => $datasetId, 'tableId' => $tableId, 'policyId' => $policyId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], RowAccessPolicy::class);
  }
  
  public function getIamPolicy($resource, GetIamPolicyRequest $postBody, $optParams = [])
  {
    $params = ['resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('getIamPolicy', [$params], Policy::class);
  }
  
  public function insert($projectId, $datasetId, $tableId, RowAccessPolicy $postBody, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'datasetId' => $datasetId, 'tableId' => $tableId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], RowAccessPolicy::class);
  }
  
  public function listRowAccessPolicies($projectId, $datasetId, $tableId, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'datasetId' => $datasetId, 'tableId' => $tableId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListRowAccessPoliciesResponse::class);
  }
  
  public function testIamPermissions($resource, TestIamPermissionsRequest $postBody, $optParams = [])
  {
    $params = ['resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('testIamPermissions', [$params], TestIamPermissionsResponse::class);
  }
  
  public function update($projectId, $datasetId, $tableId, $policyId, RowAccessPolicy $postBody, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'datasetId' => $datasetId, 'tableId' => $tableId, 'policyId' => $policyId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], RowAccessPolicy::class);
  }
}


class_alias(RowAccessPolicies::class, 'Google_Service_Bigquery_Resource_RowAccessPolicies');
