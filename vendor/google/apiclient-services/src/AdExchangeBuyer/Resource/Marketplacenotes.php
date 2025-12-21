<?php


namespace Google\Service\AdExchangeBuyer\Resource;

use Google\Service\AdExchangeBuyer\AddOrderNotesRequest;
use Google\Service\AdExchangeBuyer\AddOrderNotesResponse;
use Google\Service\AdExchangeBuyer\GetOrderNotesResponse;


class Marketplacenotes extends \Google\Service\Resource
{
  
  public function insert($proposalId, AddOrderNotesRequest $postBody, $optParams = [])
  {
    $params = ['proposalId' => $proposalId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], AddOrderNotesResponse::class);
  }
  
  public function listMarketplacenotes($proposalId, $optParams = [])
  {
    $params = ['proposalId' => $proposalId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GetOrderNotesResponse::class);
  }
}


class_alias(Marketplacenotes::class, 'Google_Service_AdExchangeBuyer_Resource_Marketplacenotes');
