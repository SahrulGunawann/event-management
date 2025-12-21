<?php


namespace Google\Service\BigQueryDataTransfer\Resource;

use Google\Service\BigQueryDataTransfer\ListTransferLogsResponse;


class ProjectsTransferConfigsRunsTransferLogs extends \Google\Service\Resource
{
  
  public function listProjectsTransferConfigsRunsTransferLogs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListTransferLogsResponse::class);
  }
}


class_alias(ProjectsTransferConfigsRunsTransferLogs::class, 'Google_Service_BigQueryDataTransfer_Resource_ProjectsTransferConfigsRunsTransferLogs');
