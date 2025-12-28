<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\ActivateManualTriggerRequest;
use Google\Service\DisplayVideo\DeactivateManualTriggerRequest;
use Google\Service\DisplayVideo\ListManualTriggersResponse;
use Google\Service\DisplayVideo\ManualTrigger;


class AdvertisersManualTriggers extends \Google\Service\Resource
{
  
  public function activate($advertiserId, $triggerId, ActivateManualTriggerRequest $postBody, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'triggerId' => $triggerId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('activate', [$params], ManualTrigger::class);
  }
  
  public function create($advertiserId, ManualTrigger $postBody, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], ManualTrigger::class);
  }
  
  public function deactivate($advertiserId, $triggerId, DeactivateManualTriggerRequest $postBody, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'triggerId' => $triggerId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('deactivate', [$params], ManualTrigger::class);
  }
  
  public function get($advertiserId, $triggerId, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'triggerId' => $triggerId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ManualTrigger::class);
  }
  
  public function listAdvertisersManualTriggers($advertiserId, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListManualTriggersResponse::class);
  }
  
  public function patch($advertiserId, $triggerId, ManualTrigger $postBody, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'triggerId' => $triggerId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], ManualTrigger::class);
  }
}


class_alias(AdvertisersManualTriggers::class, 'Google_Service_DisplayVideo_Resource_AdvertisersManualTriggers');
