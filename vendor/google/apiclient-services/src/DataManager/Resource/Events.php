<?php


namespace Google\Service\DataManager\Resource;

use Google\Service\DataManager\IngestEventsRequest;
use Google\Service\DataManager\IngestEventsResponse;


class Events extends \Google\Service\Resource
{
  
  public function ingest(IngestEventsRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('ingest', [$params], IngestEventsResponse::class);
  }
}


class_alias(Events::class, 'Google_Service_DataManager_Resource_Events');
