<?php


namespace Google\Service\Games\Resource;

use Google\Service\Games\EventDefinitionListResponse;
use Google\Service\Games\EventRecordRequest;
use Google\Service\Games\EventUpdateResponse;
use Google\Service\Games\PlayerEventListResponse;


class Events extends \Google\Service\Resource
{
  
  public function listByPlayer($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('listByPlayer', [$params], PlayerEventListResponse::class);
  }
  
  public function listDefinitions($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('listDefinitions', [$params], EventDefinitionListResponse::class);
  }
  
  public function record(EventRecordRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('record', [$params], EventUpdateResponse::class);
  }
}


class_alias(Events::class, 'Google_Service_Games_Resource_Events');
