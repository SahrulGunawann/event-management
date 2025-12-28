<?php


namespace Google\Service\ManagedKafka\Resource;

use Google\Service\ManagedKafka\ConsumerGroup;
use Google\Service\ManagedKafka\ListConsumerGroupsResponse;
use Google\Service\ManagedKafka\ManagedkafkaEmpty;


class ProjectsLocationsClustersConsumerGroups extends \Google\Service\Resource
{
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], ManagedkafkaEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ConsumerGroup::class);
  }
  
  public function listProjectsLocationsClustersConsumerGroups($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListConsumerGroupsResponse::class);
  }
  
  public function patch($name, ConsumerGroup $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], ConsumerGroup::class);
  }
}


class_alias(ProjectsLocationsClustersConsumerGroups::class, 'Google_Service_ManagedKafka_Resource_ProjectsLocationsClustersConsumerGroups');
