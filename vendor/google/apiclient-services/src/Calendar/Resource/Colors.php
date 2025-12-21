<?php


namespace Google\Service\Calendar\Resource;

use Google\Service\Calendar\Colors as ColorsModel;


class Colors extends \Google\Service\Resource
{
  
  public function get($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ColorsModel::class);
  }
}


class_alias(Colors::class, 'Google_Service_Calendar_Resource_Colors');
