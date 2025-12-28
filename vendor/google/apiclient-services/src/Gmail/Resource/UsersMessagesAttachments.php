<?php


namespace Google\Service\Gmail\Resource;

use Google\Service\Gmail\MessagePartBody;


class UsersMessagesAttachments extends \Google\Service\Resource
{
  
  public function get($userId, $messageId, $id, $optParams = [])
  {
    $params = ['userId' => $userId, 'messageId' => $messageId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], MessagePartBody::class);
  }
}


class_alias(UsersMessagesAttachments::class, 'Google_Service_Gmail_Resource_UsersMessagesAttachments');
