<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\LiveChatBan;


class LiveChatBans extends \Google\Service\Resource
{
  
  public function delete($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function insert($part, LiveChatBan $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], LiveChatBan::class);
  }
}


class_alias(LiveChatBans::class, 'Google_Service_YouTube_Resource_LiveChatBans');
