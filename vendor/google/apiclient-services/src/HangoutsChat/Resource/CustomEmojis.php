<?php


namespace Google\Service\HangoutsChat\Resource;

use Google\Service\HangoutsChat\ChatEmpty;
use Google\Service\HangoutsChat\CustomEmoji;
use Google\Service\HangoutsChat\ListCustomEmojisResponse;


class CustomEmojis extends \Google\Service\Resource
{
  
  public function create(CustomEmoji $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], CustomEmoji::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], ChatEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], CustomEmoji::class);
  }
  
  public function listCustomEmojis($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListCustomEmojisResponse::class);
  }
}


class_alias(CustomEmojis::class, 'Google_Service_HangoutsChat_Resource_CustomEmojis');
