<?php


namespace Google\Service\Storage\Resource;

use Google\Service\Storage\Notification;
use Google\Service\Storage\Notifications as NotificationsModel;


class Notifications extends \Google\Service\Resource
{
  
  public function delete($bucket, $notification, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'notification' => $notification];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($bucket, $notification, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'notification' => $notification];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Notification::class);
  }
  
  public function insert($bucket, Notification $postBody, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Notification::class);
  }
  
  public function listNotifications($bucket, $optParams = [])
  {
    $params = ['bucket' => $bucket];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], NotificationsModel::class);
  }
}


class_alias(Notifications::class, 'Google_Service_Storage_Resource_Notifications');
