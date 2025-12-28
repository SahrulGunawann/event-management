<?php


namespace Google\Service\PaymentsResellerSubscription\Resource;

use Google\Service\PaymentsResellerSubscription\CancelSubscriptionRequest;
use Google\Service\PaymentsResellerSubscription\CancelSubscriptionResponse;
use Google\Service\PaymentsResellerSubscription\EntitleSubscriptionRequest;
use Google\Service\PaymentsResellerSubscription\EntitleSubscriptionResponse;
use Google\Service\PaymentsResellerSubscription\ExtendSubscriptionRequest;
use Google\Service\PaymentsResellerSubscription\ExtendSubscriptionResponse;
use Google\Service\PaymentsResellerSubscription\ResumeSubscriptionRequest;
use Google\Service\PaymentsResellerSubscription\ResumeSubscriptionResponse;
use Google\Service\PaymentsResellerSubscription\Subscription;
use Google\Service\PaymentsResellerSubscription\SuspendSubscriptionRequest;
use Google\Service\PaymentsResellerSubscription\SuspendSubscriptionResponse;
use Google\Service\PaymentsResellerSubscription\UndoCancelSubscriptionRequest;
use Google\Service\PaymentsResellerSubscription\UndoCancelSubscriptionResponse;


class PartnersSubscriptions extends \Google\Service\Resource
{
  
  public function cancel($name, CancelSubscriptionRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], CancelSubscriptionResponse::class);
  }
  
  public function create($parent, Subscription $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Subscription::class);
  }
  
  public function entitle($name, EntitleSubscriptionRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('entitle', [$params], EntitleSubscriptionResponse::class);
  }
  
  public function extend($name, ExtendSubscriptionRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('extend', [$params], ExtendSubscriptionResponse::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Subscription::class);
  }
  
  public function provision($parent, Subscription $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('provision', [$params], Subscription::class);
  }
  
  public function resume($name, ResumeSubscriptionRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('resume', [$params], ResumeSubscriptionResponse::class);
  }
  
  public function suspend($name, SuspendSubscriptionRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('suspend', [$params], SuspendSubscriptionResponse::class);
  }
  
  public function undoCancel($name, UndoCancelSubscriptionRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('undoCancel', [$params], UndoCancelSubscriptionResponse::class);
  }
}


class_alias(PartnersSubscriptions::class, 'Google_Service_PaymentsResellerSubscription_Resource_PartnersSubscriptions');
