<?php


namespace Google\Service\Script\Resource;

use Google\Service\Script\ListScriptProcessesResponse;
use Google\Service\Script\ListUserProcessesResponse;


class Processes extends \Google\Service\Resource
{
  
  public function listProcesses($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListUserProcessesResponse::class);
  }
  
  public function listScriptProcesses($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('listScriptProcesses', [$params], ListScriptProcessesResponse::class);
  }
}


class_alias(Processes::class, 'Google_Service_Script_Resource_Processes');
