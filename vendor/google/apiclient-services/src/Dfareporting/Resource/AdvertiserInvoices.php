<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\AdvertiserInvoicesListResponse;


class AdvertiserInvoices extends \Google\Service\Resource
{
  
  public function listAdvertiserInvoices($profileId, $advertiserId, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'advertiserId' => $advertiserId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], AdvertiserInvoicesListResponse::class);
  }
}


class_alias(AdvertiserInvoices::class, 'Google_Service_Dfareporting_Resource_AdvertiserInvoices');
