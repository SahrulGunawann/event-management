<?php


namespace Google\Service\Meet\Resource;

use Google\Service\Meet\ListParticipantsResponse;
use Google\Service\Meet\Participant;


class ConferenceRecordsParticipants extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Participant::class);
  }
  
  public function listConferenceRecordsParticipants($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListParticipantsResponse::class);
  }
}


class_alias(ConferenceRecordsParticipants::class, 'Google_Service_Meet_Resource_ConferenceRecordsParticipants');
