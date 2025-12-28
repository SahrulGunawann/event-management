<?php


namespace Google\Service\AdExchangeBuyer\Resource;

use Google\Service\AdExchangeBuyer\UpdatePrivateAuctionProposalRequest;


class Marketplaceprivateauction extends \Google\Service\Resource
{
  
  public function updateproposal($privateAuctionId, UpdatePrivateAuctionProposalRequest $postBody, $optParams = [])
  {
    $params = ['privateAuctionId' => $privateAuctionId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateproposal', [$params]);
  }
}


class_alias(Marketplaceprivateauction::class, 'Google_Service_AdExchangeBuyer_Resource_Marketplaceprivateauction');
