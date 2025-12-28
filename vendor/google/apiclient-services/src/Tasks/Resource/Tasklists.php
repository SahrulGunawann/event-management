<?php


namespace Google\Service\Tasks\Resource;

use Google\Service\Tasks\TaskList;
use Google\Service\Tasks\TaskLists as TaskListsModel;


class Tasklists extends \Google\Service\Resource
{
  
  public function delete($tasklist, $optParams = [])
  {
    $params = ['tasklist' => $tasklist];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($tasklist, $optParams = [])
  {
    $params = ['tasklist' => $tasklist];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TaskList::class);
  }
  
  public function insert(TaskList $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], TaskList::class);
  }
  
  public function listTasklists($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], TaskListsModel::class);
  }
  
  public function patch($tasklist, TaskList $postBody, $optParams = [])
  {
    $params = ['tasklist' => $tasklist, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], TaskList::class);
  }
  
  public function update($tasklist, TaskList $postBody, $optParams = [])
  {
    $params = ['tasklist' => $tasklist, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], TaskList::class);
  }
}


class_alias(Tasklists::class, 'Google_Service_Tasks_Resource_Tasklists');
