<?php


namespace Google\Service\AdExchangeBuyer\Resource;

use Google\Service\AdExchangeBuyer\Creative;
use Google\Service\AdExchangeBuyer\CreativeDealIds;
use Google\Service\AdExchangeBuyer\CreativesList;


class Creatives extends \Google\Service\Resource
{
  
  public function addDeal($accountId, $buyerCreativeId, $dealId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'buyerCreativeId' => $buyerCreativeId, 'dealId' => $dealId];
    $params = array_merge($params, $optParams);
    return $this->call('addDeal', [$params]);
  }
  
  public function get($accountId, $buyerCreativeId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'buyerCreativeId' => $buyerCreativeId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Creative::class);
  }
  
  public function insert(Creative $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Creative::class);
  }
  
  public function listCreatives($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], CreativesList::class);
  }
  
  public function listDeals($accountId, $buyerCreativeId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'buyerCreativeId' => $buyerCreativeId];
    $params = array_merge($params, $optParams);
    return $this->call('listDeals', [$params], CreativeDealIds::class);
  }
  
  public function removeDeal($accountId, $buyerCreativeId, $dealId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'buyerCreativeId' => $buyerCreativeId, 'dealId' => $dealId];
    $params = array_merge($params, $optParams);
    return $this->call('removeDeal', [$params]);
  }
}


class_alias(Creatives::class, 'Google_Service_AdExchangeBuyer_Resource_Creatives');
