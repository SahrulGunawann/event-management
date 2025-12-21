<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\AccountActiveAdSummary;


class AccountActiveAdSummaries extends \Google\Service\Resource
{
  
  public function get($profileId, $summaryAccountId, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'summaryAccountId' => $summaryAccountId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AccountActiveAdSummary::class);
  }
}


class_alias(AccountActiveAdSummaries::class, 'Google_Service_Dfareporting_Resource_AccountActiveAdSummaries');
