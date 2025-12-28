<?php


namespace Google\Service\AdExchangeBuyer\Resource;

use Google\Service\AdExchangeBuyer\GetPublisherProfilesByAccountIdResponse;


class Pubprofiles extends \Google\Service\Resource
{
  
  public function listPubprofiles($accountId, $optParams = [])
  {
    $params = ['accountId' => $accountId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GetPublisherProfilesByAccountIdResponse::class);
  }
}


class_alias(Pubprofiles::class, 'Google_Service_AdExchangeBuyer_Resource_Pubprofiles');
