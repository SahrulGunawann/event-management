<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\CancelSubscriptionPurchaseRequest;
use Google\Service\AndroidPublisher\CancelSubscriptionPurchaseResponse;
use Google\Service\AndroidPublisher\RevokeSubscriptionPurchaseRequest;
use Google\Service\AndroidPublisher\RevokeSubscriptionPurchaseResponse;
use Google\Service\AndroidPublisher\SubscriptionPurchaseV2;


class PurchasesSubscriptionsv2 extends \Google\Service\Resource
{
  
  public function cancel($packageName, $token, CancelSubscriptionPurchaseRequest $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'token' => $token, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], CancelSubscriptionPurchaseResponse::class);
  }
  
  public function get($packageName, $token, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'token' => $token];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], SubscriptionPurchaseV2::class);
  }
  
  public function revoke($packageName, $token, RevokeSubscriptionPurchaseRequest $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'token' => $token, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('revoke', [$params], RevokeSubscriptionPurchaseResponse::class);
  }
}


class_alias(PurchasesSubscriptionsv2::class, 'Google_Service_AndroidPublisher_Resource_PurchasesSubscriptionsv2');
