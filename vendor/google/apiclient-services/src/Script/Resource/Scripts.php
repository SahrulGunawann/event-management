<?php


namespace Google\Service\Script\Resource;

use Google\Service\Script\ExecutionRequest;
use Google\Service\Script\Operation;


class Scripts extends \Google\Service\Resource
{
  
  public function run($scriptId, ExecutionRequest $postBody, $optParams = [])
  {
    $params = ['scriptId' => $scriptId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('run', [$params], Operation::class);
  }
}


class_alias(Scripts::class, 'Google_Service_Script_Resource_Scripts');
