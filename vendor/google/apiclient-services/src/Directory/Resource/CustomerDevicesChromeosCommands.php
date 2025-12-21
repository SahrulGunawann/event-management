<?php


namespace Google\Service\Directory\Resource;

use Google\Service\Directory\DirectoryChromeosdevicesCommand;


class CustomerDevicesChromeosCommands extends \Google\Service\Resource
{
  
  public function get($customerId, $deviceId, $commandId, $optParams = [])
  {
    $params = ['customerId' => $customerId, 'deviceId' => $deviceId, 'commandId' => $commandId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DirectoryChromeosdevicesCommand::class);
  }
}


class_alias(CustomerDevicesChromeosCommands::class, 'Google_Service_Directory_Resource_CustomerDevicesChromeosCommands');
