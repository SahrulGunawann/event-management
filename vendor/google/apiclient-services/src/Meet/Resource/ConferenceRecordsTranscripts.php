<?php


namespace Google\Service\Meet\Resource;

use Google\Service\Meet\ListTranscriptsResponse;
use Google\Service\Meet\Transcript;


class ConferenceRecordsTranscripts extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Transcript::class);
  }
  
  public function listConferenceRecordsTranscripts($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListTranscriptsResponse::class);
  }
}


class_alias(ConferenceRecordsTranscripts::class, 'Google_Service_Meet_Resource_ConferenceRecordsTranscripts');
