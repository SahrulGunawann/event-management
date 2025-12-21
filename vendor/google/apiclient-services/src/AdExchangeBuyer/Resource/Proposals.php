<?php


namespace Google\Service\AdExchangeBuyer\Resource;

use Google\Service\AdExchangeBuyer\CreateOrdersRequest;
use Google\Service\AdExchangeBuyer\CreateOrdersResponse;
use Google\Service\AdExchangeBuyer\GetOrdersResponse;
use Google\Service\AdExchangeBuyer\Proposal;


class Proposals extends \Google\Service\Resource
{
  
  public function get($proposalId, $optParams = [])
  {
    $params = ['proposalId' => $proposalId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Proposal::class);
  }
  
  public function insert(CreateOrdersRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], CreateOrdersResponse::class);
  }
  
  public function patch($proposalId, $revisionNumber, $updateAction, Proposal $postBody, $optParams = [])
  {
    $params = ['proposalId' => $proposalId, 'revisionNumber' => $revisionNumber, 'updateAction' => $updateAction, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Proposal::class);
  }
  
  public function search($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], GetOrdersResponse::class);
  }
  
  public function setupcomplete($proposalId, $optParams = [])
  {
    $params = ['proposalId' => $proposalId];
    $params = array_merge($params, $optParams);
    return $this->call('setupcomplete', [$params]);
  }
  
  public function update($proposalId, $revisionNumber, $updateAction, Proposal $postBody, $optParams = [])
  {
    $params = ['proposalId' => $proposalId, 'revisionNumber' => $revisionNumber, 'updateAction' => $updateAction, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Proposal::class);
  }
}


class_alias(Proposals::class, 'Google_Service_AdExchangeBuyer_Resource_Proposals');
