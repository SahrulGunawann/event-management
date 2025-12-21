<?php


namespace Google\Service\Batch\Resource;

use Google\Service\Batch\ReportAgentStateRequest;
use Google\Service\Batch\ReportAgentStateResponse;


class ProjectsLocationsState extends \Google\Service\Resource
{
  
  public function report($parent, ReportAgentStateRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('report', [$params], ReportAgentStateResponse::class);
  }
}


class_alias(ProjectsLocationsState::class, 'Google_Service_Batch_Resource_ProjectsLocationsState');
