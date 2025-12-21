<?php


namespace Google\Service\AdExchangeBuyer\Resource;

use Google\Service\AdExchangeBuyer\BillingInfo as BillingInfoModel;
use Google\Service\AdExchangeBuyer\BillingInfoList;


class BillingInfo extends \Google\Service\Resource
{
  
  public function get($accountId, $optParams = [])
  {
    $params = ['accountId' => $accountId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], BillingInfoModel::class);
  }
  
  public function listBillingInfo($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], BillingInfoList::class);
  }
}


class_alias(BillingInfo::class, 'Google_Service_AdExchangeBuyer_Resource_BillingInfo');
