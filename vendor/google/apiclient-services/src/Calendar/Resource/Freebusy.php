<?php


namespace Google\Service\Calendar\Resource;

use Google\Service\Calendar\FreeBusyRequest;
use Google\Service\Calendar\FreeBusyResponse;


class Freebusy extends \Google\Service\Resource
{
  
  public function query(FreeBusyRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('query', [$params], FreeBusyResponse::class);
  }
}


class_alias(Freebusy::class, 'Google_Service_Calendar_Resource_Freebusy');
