<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\Subscription;
use Google\Service\YouTube\SubscriptionListResponse;


class Subscriptions extends \Google\Service\Resource
{
  
  public function delete($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function insert($part, Subscription $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Subscription::class);
  }
  
  public function listSubscriptions($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], SubscriptionListResponse::class);
  }
}


class_alias(Subscriptions::class, 'Google_Service_YouTube_Resource_Subscriptions');
