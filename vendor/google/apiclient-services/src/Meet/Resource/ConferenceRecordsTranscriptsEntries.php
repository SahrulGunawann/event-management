<?php


namespace Google\Service\Meet\Resource;

use Google\Service\Meet\ListTranscriptEntriesResponse;
use Google\Service\Meet\TranscriptEntry;


class ConferenceRecordsTranscriptsEntries extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TranscriptEntry::class);
  }
  
  public function listConferenceRecordsTranscriptsEntries($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListTranscriptEntriesResponse::class);
  }
}


class_alias(ConferenceRecordsTranscriptsEntries::class, 'Google_Service_Meet_Resource_ConferenceRecordsTranscriptsEntries');
