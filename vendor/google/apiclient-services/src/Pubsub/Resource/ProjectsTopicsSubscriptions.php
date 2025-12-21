<?php


namespace Google\Service\Pubsub\Resource;

use Google\Service\Pubsub\ListTopicSubscriptionsResponse;


class ProjectsTopicsSubscriptions extends \Google\Service\Resource
{
  
  public function listProjectsTopicsSubscriptions($topic, $optParams = [])
  {
    $params = ['topic' => $topic];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListTopicSubscriptionsResponse::class);
  }
}


class_alias(ProjectsTopicsSubscriptions::class, 'Google_Service_Pubsub_Resource_ProjectsTopicsSubscriptions');
