<?php


namespace Google\Service\Directory\Resource;

use Google\Service\Directory\Channel;


class Channels extends \Google\Service\Resource
{
  
  public function stop(Channel $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('stop', [$params]);
  }
}


class_alias(Channels::class, 'Google_Service_Directory_Resource_Channels');
