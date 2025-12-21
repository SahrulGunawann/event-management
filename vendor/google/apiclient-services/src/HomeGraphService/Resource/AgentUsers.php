<?php


namespace Google\Service\HomeGraphService\Resource;

use Google\Service\HomeGraphService\HomegraphEmpty;


class AgentUsers extends \Google\Service\Resource
{
  
  public function delete($agentUserId, $optParams = [])
  {
    $params = ['agentUserId' => $agentUserId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], HomegraphEmpty::class);
  }
}


class_alias(AgentUsers::class, 'Google_Service_HomeGraphService_Resource_AgentUsers');
