<?php


namespace Google\Service\Meet\Resource;

use Google\Service\Meet\ListParticipantSessionsResponse;
use Google\Service\Meet\ParticipantSession;


class ConferenceRecordsParticipantsParticipantSessions extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ParticipantSession::class);
  }
  
  public function listConferenceRecordsParticipantsParticipantSessions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListParticipantSessionsResponse::class);
  }
}


class_alias(ConferenceRecordsParticipantsParticipantSessions::class, 'Google_Service_Meet_Resource_ConferenceRecordsParticipantsParticipantSessions');
