<?php


namespace Google\Service\Bigquery\Resource;

use Google\Service\Bigquery\TableDataInsertAllRequest;
use Google\Service\Bigquery\TableDataInsertAllResponse;
use Google\Service\Bigquery\TableDataList;


class Tabledata extends \Google\Service\Resource
{
  
  public function insertAll($projectId, $datasetId, $tableId, TableDataInsertAllRequest $postBody, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'datasetId' => $datasetId, 'tableId' => $tableId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insertAll', [$params], TableDataInsertAllResponse::class);
  }
  
  public function listTabledata($projectId, $datasetId, $tableId, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'datasetId' => $datasetId, 'tableId' => $tableId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], TableDataList::class);
  }
}


class_alias(Tabledata::class, 'Google_Service_Bigquery_Resource_Tabledata');
