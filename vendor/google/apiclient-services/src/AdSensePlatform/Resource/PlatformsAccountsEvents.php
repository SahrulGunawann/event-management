<?php


namespace Google\Service\AdSensePlatform\Resource;

use Google\Service\AdSensePlatform\Event;


class PlatformsAccountsEvents extends \Google\Service\Resource
{
  
  public function create($parent, Event $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Event::class);
  }
}


class_alias(PlatformsAccountsEvents::class, 'Google_Service_AdSensePlatform_Resource_PlatformsAccountsEvents');
