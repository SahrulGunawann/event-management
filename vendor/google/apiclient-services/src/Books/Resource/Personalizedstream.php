<?php


namespace Google\Service\Books\Resource;

use Google\Service\Books\Discoveryclusters;


class Personalizedstream extends \Google\Service\Resource
{
  
  public function get($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Discoveryclusters::class);
  }
}


class_alias(Personalizedstream::class, 'Google_Service_Books_Resource_Personalizedstream');
