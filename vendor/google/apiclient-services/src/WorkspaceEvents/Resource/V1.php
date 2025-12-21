<?php


namespace Google\Service\WorkspaceEvents\Resource;

use Google\Service\WorkspaceEvents\AgentCard;


class V1 extends \Google\Service\Resource
{
  
  public function getCard($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('getCard', [$params], AgentCard::class);
  }
}


class_alias(V1::class, 'Google_Service_WorkspaceEvents_Resource_V1');
