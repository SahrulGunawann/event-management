<?php


namespace Google\Service\Merchant\Resource;

use Google\Service\Merchant\SearchRequest;
use Google\Service\Merchant\SearchResponse;


class AccountsReports extends \Google\Service\Resource
{
  
  public function search($parent, SearchRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], SearchResponse::class);
  }
}


class_alias(AccountsReports::class, 'Google_Service_Merchant_Resource_AccountsReports');
