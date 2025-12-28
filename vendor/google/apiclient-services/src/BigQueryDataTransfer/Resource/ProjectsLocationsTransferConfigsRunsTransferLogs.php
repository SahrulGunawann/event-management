<?php


namespace Google\Service\BigQueryDataTransfer\Resource;

use Google\Service\BigQueryDataTransfer\ListTransferLogsResponse;


class ProjectsLocationsTransferConfigsRunsTransferLogs extends \Google\Service\Resource
{
  
  public function listProjectsLocationsTransferConfigsRunsTransferLogs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListTransferLogsResponse::class);
  }
}


class_alias(ProjectsLocationsTransferConfigsRunsTransferLogs::class, 'Google_Service_BigQueryDataTransfer_Resource_ProjectsLocationsTransferConfigsRunsTransferLogs');
