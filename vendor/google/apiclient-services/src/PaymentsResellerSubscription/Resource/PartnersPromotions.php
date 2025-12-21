<?php


namespace Google\Service\PaymentsResellerSubscription\Resource;

use Google\Service\PaymentsResellerSubscription\FindEligiblePromotionsRequest;
use Google\Service\PaymentsResellerSubscription\FindEligiblePromotionsResponse;
use Google\Service\PaymentsResellerSubscription\ListPromotionsResponse;


class PartnersPromotions extends \Google\Service\Resource
{
  
  public function findEligible($parent, FindEligiblePromotionsRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('findEligible', [$params], FindEligiblePromotionsResponse::class);
  }
  
  public function listPartnersPromotions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPromotionsResponse::class);
  }
}


class_alias(PartnersPromotions::class, 'Google_Service_PaymentsResellerSubscription_Resource_PartnersPromotions');
