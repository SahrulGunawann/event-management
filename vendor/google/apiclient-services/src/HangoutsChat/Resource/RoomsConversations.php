<?php


namespace Google\Service\HangoutsChat\Resource;

use Google\Service\HangoutsChat\Message;


class RoomsConversations extends \Google\Service\Resource
{
  
  public function messages($parent, Message $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('messages', [$params], Message::class);
  }
}


class_alias(RoomsConversations::class, 'Google_Service_HangoutsChat_Resource_RoomsConversations');
