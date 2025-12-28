<?php


namespace Google\Service\PaymentsResellerSubscription\Resource;

use Google\Service\PaymentsResellerSubscription\GenerateUserSessionRequest;
use Google\Service\PaymentsResellerSubscription\GenerateUserSessionResponse;


class PartnersUserSessions extends \Google\Service\Resource
{
  
  public function generate($parent, GenerateUserSessionRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('generate', [$params], GenerateUserSessionResponse::class);
  }
}


class_alias(PartnersUserSessions::class, 'Google_Service_PaymentsResellerSubscription_Resource_PartnersUserSessions');
