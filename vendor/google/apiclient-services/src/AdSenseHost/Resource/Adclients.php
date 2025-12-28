<?php


namespace Google\Service\AdSenseHost\Resource;

use Google\Service\AdSenseHost\AdClient;
use Google\Service\AdSenseHost\AdClients as AdClientsModel;


class Adclients extends \Google\Service\Resource
{
  
  public function get($adClientId, $optParams = [])
  {
    $params = ['adClientId' => $adClientId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AdClient::class);
  }
  
  public function listAdclients($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], AdClientsModel::class);
  }
}


class_alias(Adclients::class, 'Google_Service_AdSenseHost_Resource_Adclients');
