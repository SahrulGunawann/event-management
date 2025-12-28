<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\CheckoutSettings;
use Google\Service\ShoppingContent\InsertCheckoutSettingsRequest;


class FreelistingsprogramCheckoutsettings extends \Google\Service\Resource
{
  
  public function delete($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], CheckoutSettings::class);
  }
  
  public function insert($merchantId, InsertCheckoutSettingsRequest $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], CheckoutSettings::class);
  }
}


class_alias(FreelistingsprogramCheckoutsettings::class, 'Google_Service_ShoppingContent_Resource_FreelistingsprogramCheckoutsettings');
