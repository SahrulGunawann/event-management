<?php


namespace Google\Service\Pubsub\Resource;

use Google\Service\Pubsub\ListTopicSnapshotsResponse;


class ProjectsTopicsSnapshots extends \Google\Service\Resource
{
  
  public function listProjectsTopicsSnapshots($topic, $optParams = [])
  {
    $params = ['topic' => $topic];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListTopicSnapshotsResponse::class);
  }
}


class_alias(ProjectsTopicsSnapshots::class, 'Google_Service_Pubsub_Resource_ProjectsTopicsSnapshots');
