<?php


namespace Google\Service\Gmail\Resource;

use Google\Service\Gmail\Label;
use Google\Service\Gmail\ListLabelsResponse;


class UsersLabels extends \Google\Service\Resource
{
  
  public function create($userId, Label $postBody, $optParams = [])
  {
    $params = ['userId' => $userId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Label::class);
  }
  
  public function delete($userId, $id, $optParams = [])
  {
    $params = ['userId' => $userId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($userId, $id, $optParams = [])
  {
    $params = ['userId' => $userId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Label::class);
  }
  
  public function listUsersLabels($userId, $optParams = [])
  {
    $params = ['userId' => $userId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLabelsResponse::class);
  }
  
  public function patch($userId, $id, Label $postBody, $optParams = [])
  {
    $params = ['userId' => $userId, 'id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Label::class);
  }
  
  public function update($userId, $id, Label $postBody, $optParams = [])
  {
    $params = ['userId' => $userId, 'id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Label::class);
  }
}


class_alias(UsersLabels::class, 'Google_Service_Gmail_Resource_UsersLabels');
