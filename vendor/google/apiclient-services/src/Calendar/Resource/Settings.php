<?php


namespace Google\Service\Calendar\Resource;

use Google\Service\Calendar\Channel;
use Google\Service\Calendar\Setting;
use Google\Service\Calendar\Settings as SettingsModel;


class Settings extends \Google\Service\Resource
{
  
  public function get($setting, $optParams = [])
  {
    $params = ['setting' => $setting];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Setting::class);
  }
  
  public function listSettings($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], SettingsModel::class);
  }
  
  public function watch(Channel $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('watch', [$params], Channel::class);
  }
}


class_alias(Settings::class, 'Google_Service_Calendar_Resource_Settings');
