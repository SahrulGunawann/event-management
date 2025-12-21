<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\ListInvoicesResponse;
use Google\Service\DisplayVideo\LookupInvoiceCurrencyResponse;


class AdvertisersInvoices extends \Google\Service\Resource
{
  
  public function listAdvertisersInvoices($advertiserId, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListInvoicesResponse::class);
  }
  
  public function lookupInvoiceCurrency($advertiserId, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId];
    $params = array_merge($params, $optParams);
    return $this->call('lookupInvoiceCurrency', [$params], LookupInvoiceCurrencyResponse::class);
  }
}


class_alias(AdvertisersInvoices::class, 'Google_Service_DisplayVideo_Resource_AdvertisersInvoices');
