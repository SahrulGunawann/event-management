<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\LiveChatMessage;
use Google\Service\YouTube\LiveChatMessageListResponse;


class LiveChatMessages extends \Google\Service\Resource
{
  
  public function delete($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function insert($part, LiveChatMessage $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], LiveChatMessage::class);
  }
  
  public function listLiveChatMessages($liveChatId, $part, $optParams = [])
  {
    $params = ['liveChatId' => $liveChatId, 'part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], LiveChatMessageListResponse::class);
  }
  
  public function transition($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('transition', [$params], LiveChatMessage::class);
  }
}


class_alias(LiveChatMessages::class, 'Google_Service_YouTube_Resource_LiveChatMessages');
