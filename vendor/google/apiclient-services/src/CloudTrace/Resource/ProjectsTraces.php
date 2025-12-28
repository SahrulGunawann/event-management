<?php


namespace Google\Service\CloudTrace\Resource;

use Google\Service\CloudTrace\BatchWriteSpansRequest;
use Google\Service\CloudTrace\CloudtraceEmpty;


class ProjectsTraces extends \Google\Service\Resource
{
  
  public function batchWrite($name, BatchWriteSpansRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchWrite', [$params], CloudtraceEmpty::class);
  }
}


class_alias(ProjectsTraces::class, 'Google_Service_CloudTrace_Resource_ProjectsTraces');
