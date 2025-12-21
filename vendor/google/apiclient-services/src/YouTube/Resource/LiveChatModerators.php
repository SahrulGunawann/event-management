<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\LiveChatModerator;
use Google\Service\YouTube\LiveChatModeratorListResponse;


class LiveChatModerators extends \Google\Service\Resource
{
  
  public function delete($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function insert($part, LiveChatModerator $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], LiveChatModerator::class);
  }
  
  public function listLiveChatModerators($liveChatId, $part, $optParams = [])
  {
    $params = ['liveChatId' => $liveChatId, 'part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], LiveChatModeratorListResponse::class);
  }
}


class_alias(LiveChatModerators::class, 'Google_Service_YouTube_Resource_LiveChatModerators');
