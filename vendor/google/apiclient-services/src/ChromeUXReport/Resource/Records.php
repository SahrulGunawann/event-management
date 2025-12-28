<?php


namespace Google\Service\ChromeUXReport\Resource;

use Google\Service\ChromeUXReport\QueryHistoryRequest;
use Google\Service\ChromeUXReport\QueryHistoryResponse;
use Google\Service\ChromeUXReport\QueryRequest;
use Google\Service\ChromeUXReport\QueryResponse;


class Records extends \Google\Service\Resource
{
  
  public function queryHistoryRecord(QueryHistoryRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('queryHistoryRecord', [$params], QueryHistoryResponse::class);
  }
  
  public function queryRecord(QueryRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('queryRecord', [$params], QueryResponse::class);
  }
}


class_alias(Records::class, 'Google_Service_ChromeUXReport_Resource_Records');
