<?php


namespace Google\Service\Clouderrorreporting\Resource;

use Google\Service\Clouderrorreporting\ListEventsResponse;
use Google\Service\Clouderrorreporting\ReportErrorEventResponse;
use Google\Service\Clouderrorreporting\ReportedErrorEvent;


class ProjectsEvents extends \Google\Service\Resource
{
  
  public function listProjectsEvents($projectName, $optParams = [])
  {
    $params = ['projectName' => $projectName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListEventsResponse::class);
  }
  
  public function report($projectName, ReportedErrorEvent $postBody, $optParams = [])
  {
    $params = ['projectName' => $projectName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('report', [$params], ReportErrorEventResponse::class);
  }
}


class_alias(ProjectsEvents::class, 'Google_Service_Clouderrorreporting_Resource_ProjectsEvents');
