<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\ListRepricingRulesResponse;
use Google\Service\ShoppingContent\RepricingRule;


class Repricingrules extends \Google\Service\Resource
{
  
  public function create($merchantId, RepricingRule $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], RepricingRule::class);
  }
  
  public function delete($merchantId, $ruleId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'ruleId' => $ruleId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($merchantId, $ruleId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'ruleId' => $ruleId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], RepricingRule::class);
  }
  
  public function listRepricingrules($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListRepricingRulesResponse::class);
  }
  
  public function patch($merchantId, $ruleId, RepricingRule $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'ruleId' => $ruleId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], RepricingRule::class);
  }
}


class_alias(Repricingrules::class, 'Google_Service_ShoppingContent_Resource_Repricingrules');
