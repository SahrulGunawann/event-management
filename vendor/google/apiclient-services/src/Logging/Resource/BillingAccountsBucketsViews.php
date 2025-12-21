<?php


namespace Google\Service\Logging\Resource;

use Google\Service\Logging\LogView;


class BillingAccountsBucketsViews extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], LogView::class);
  }
}


class_alias(BillingAccountsBucketsViews::class, 'Google_Service_Logging_Resource_BillingAccountsBucketsViews');
