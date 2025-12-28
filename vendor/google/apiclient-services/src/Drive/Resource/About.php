<?php


namespace Google\Service\Drive\Resource;

use Google\Service\Drive\About as AboutModel;


class About extends \Google\Service\Resource
{
  
  public function get($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AboutModel::class);
  }
}


class_alias(About::class, 'Google_Service_Drive_Resource_About');
