<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\CreateSdfDownloadTaskRequest;
use Google\Service\DisplayVideo\Operation;


class Sdfdownloadtasks extends \Google\Service\Resource
{
  
  public function create(CreateSdfDownloadTaskRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Operation::class);
  }
}


class_alias(Sdfdownloadtasks::class, 'Google_Service_DisplayVideo_Resource_Sdfdownloadtasks');
