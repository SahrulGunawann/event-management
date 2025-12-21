<?php


namespace Google\Service\GamesManagement\Resource;

use Google\Service\GamesManagement\HiddenPlayerList;


class Applications extends \Google\Service\Resource
{
  
  public function listHidden($applicationId, $optParams = [])
  {
    $params = ['applicationId' => $applicationId];
    $params = array_merge($params, $optParams);
    return $this->call('listHidden', [$params], HiddenPlayerList::class);
  }
}


class_alias(Applications::class, 'Google_Service_GamesManagement_Resource_Applications');
