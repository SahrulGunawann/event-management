<?php


namespace Google\Service\WorkspaceEvents\Resource;

use Google\Service\WorkspaceEvents\SendMessageRequest;
use Google\Service\WorkspaceEvents\StreamResponse;


class Message extends \Google\Service\Resource
{
  
  public function stream(SendMessageRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('stream', [$params], StreamResponse::class);
  }
}


class_alias(Message::class, 'Google_Service_WorkspaceEvents_Resource_Message');
