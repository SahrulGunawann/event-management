<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\ShippingSettings as ShippingSettingsModel;
use Google\Service\ShoppingContent\ShippingsettingsCustomBatchRequest;
use Google\Service\ShoppingContent\ShippingsettingsCustomBatchResponse;
use Google\Service\ShoppingContent\ShippingsettingsGetSupportedCarriersResponse;
use Google\Service\ShoppingContent\ShippingsettingsGetSupportedHolidaysResponse;
use Google\Service\ShoppingContent\ShippingsettingsGetSupportedPickupServicesResponse;
use Google\Service\ShoppingContent\ShippingsettingsListResponse;


class Shippingsettings extends \Google\Service\Resource
{
  
  public function custombatch(ShippingsettingsCustomBatchRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('custombatch', [$params], ShippingsettingsCustomBatchResponse::class);
  }
  
  public function get($merchantId, $accountId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'accountId' => $accountId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ShippingSettingsModel::class);
  }
  
  public function getsupportedcarriers($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('getsupportedcarriers', [$params], ShippingsettingsGetSupportedCarriersResponse::class);
  }
  
  public function getsupportedholidays($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('getsupportedholidays', [$params], ShippingsettingsGetSupportedHolidaysResponse::class);
  }
  
  public function getsupportedpickupservices($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('getsupportedpickupservices', [$params], ShippingsettingsGetSupportedPickupServicesResponse::class);
  }
  
  public function listShippingsettings($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ShippingsettingsListResponse::class);
  }
  
  public function update($merchantId, $accountId, ShippingSettingsModel $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'accountId' => $accountId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], ShippingSettingsModel::class);
  }
}


class_alias(Shippingsettings::class, 'Google_Service_ShoppingContent_Resource_Shippingsettings');
