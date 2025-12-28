<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\SuperChatEventListResponse;


class SuperChatEvents extends \Google\Service\Resource
{
  
  public function listSuperChatEvents($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], SuperChatEventListResponse::class);
  }
}


class_alias(SuperChatEvents::class, 'Google_Service_YouTube_Resource_SuperChatEvents');
