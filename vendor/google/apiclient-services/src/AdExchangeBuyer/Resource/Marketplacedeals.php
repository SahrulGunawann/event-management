<?php


namespace Google\Service\AdExchangeBuyer\Resource;

use Google\Service\AdExchangeBuyer\AddOrderDealsRequest;
use Google\Service\AdExchangeBuyer\AddOrderDealsResponse;
use Google\Service\AdExchangeBuyer\DeleteOrderDealsRequest;
use Google\Service\AdExchangeBuyer\DeleteOrderDealsResponse;
use Google\Service\AdExchangeBuyer\EditAllOrderDealsRequest;
use Google\Service\AdExchangeBuyer\EditAllOrderDealsResponse;
use Google\Service\AdExchangeBuyer\GetOrderDealsResponse;


class Marketplacedeals extends \Google\Service\Resource
{
  
  public function delete($proposalId, DeleteOrderDealsRequest $postBody, $optParams = [])
  {
    $params = ['proposalId' => $proposalId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], DeleteOrderDealsResponse::class);
  }
  
  public function insert($proposalId, AddOrderDealsRequest $postBody, $optParams = [])
  {
    $params = ['proposalId' => $proposalId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], AddOrderDealsResponse::class);
  }
  
  public function listMarketplacedeals($proposalId, $optParams = [])
  {
    $params = ['proposalId' => $proposalId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GetOrderDealsResponse::class);
  }
  
  public function update($proposalId, EditAllOrderDealsRequest $postBody, $optParams = [])
  {
    $params = ['proposalId' => $proposalId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], EditAllOrderDealsResponse::class);
  }
}


class_alias(Marketplacedeals::class, 'Google_Service_AdExchangeBuyer_Resource_Marketplacedeals');
