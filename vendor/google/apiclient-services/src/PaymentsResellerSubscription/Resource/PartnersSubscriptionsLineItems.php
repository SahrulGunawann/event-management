<?php


namespace Google\Service\PaymentsResellerSubscription\Resource;

use Google\Service\PaymentsResellerSubscription\SubscriptionLineItem;


class PartnersSubscriptionsLineItems extends \Google\Service\Resource
{
  
  public function patch($name, SubscriptionLineItem $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], SubscriptionLineItem::class);
  }
}


class_alias(PartnersSubscriptionsLineItems::class, 'Google_Service_PaymentsResellerSubscription_Resource_PartnersSubscriptionsLineItems');
