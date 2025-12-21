<?php


namespace Google\Service\Adsense\Resource;

use Google\Service\Adsense\ListUrlChannelsResponse;
use Google\Service\Adsense\UrlChannel;


class AccountsAdclientsUrlchannels extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], UrlChannel::class);
  }
  
  public function listAccountsAdclientsUrlchannels($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListUrlChannelsResponse::class);
  }
}


class_alias(AccountsAdclientsUrlchannels::class, 'Google_Service_Adsense_Resource_AccountsAdclientsUrlchannels');
