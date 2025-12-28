<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\ListRepricingRuleReportsResponse;


class RepricingrulesRepricingreports extends \Google\Service\Resource
{
  
  public function listRepricingrulesRepricingreports($merchantId, $ruleId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'ruleId' => $ruleId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListRepricingRuleReportsResponse::class);
  }
}


class_alias(RepricingrulesRepricingreports::class, 'Google_Service_ShoppingContent_Resource_RepricingrulesRepricingreports');
