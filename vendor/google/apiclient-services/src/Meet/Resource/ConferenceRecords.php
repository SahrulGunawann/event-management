<?php


namespace Google\Service\Meet\Resource;

use Google\Service\Meet\ConferenceRecord;
use Google\Service\Meet\ListConferenceRecordsResponse;


class ConferenceRecords extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ConferenceRecord::class);
  }
  
  public function listConferenceRecords($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListConferenceRecordsResponse::class);
  }
}


class_alias(ConferenceRecords::class, 'Google_Service_Meet_Resource_ConferenceRecords');
