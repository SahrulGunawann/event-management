<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\TrackCountryAvailability;


class EditsCountryavailability extends \Google\Service\Resource
{
  
  public function get($packageName, $editId, $track, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId, 'track' => $track];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TrackCountryAvailability::class);
  }
}


class_alias(EditsCountryavailability::class, 'Google_Service_AndroidPublisher_Resource_EditsCountryavailability');
