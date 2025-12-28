<?php


namespace Google\Service\Logging\Resource;

use Google\Service\Logging\CopyLogEntriesRequest;
use Google\Service\Logging\ListLogEntriesRequest;
use Google\Service\Logging\ListLogEntriesResponse;
use Google\Service\Logging\Operation;
use Google\Service\Logging\TailLogEntriesRequest;
use Google\Service\Logging\TailLogEntriesResponse;
use Google\Service\Logging\WriteLogEntriesRequest;
use Google\Service\Logging\WriteLogEntriesResponse;


class Entries extends \Google\Service\Resource
{
  
  public function copy(CopyLogEntriesRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('copy', [$params], Operation::class);
  }
  
  public function listEntries(ListLogEntriesRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLogEntriesResponse::class);
  }
  
  public function tail(TailLogEntriesRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('tail', [$params], TailLogEntriesResponse::class);
  }
  
  public function write(WriteLogEntriesRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('write', [$params], WriteLogEntriesResponse::class);
  }
}


class_alias(Entries::class, 'Google_Service_Logging_Resource_Entries');
