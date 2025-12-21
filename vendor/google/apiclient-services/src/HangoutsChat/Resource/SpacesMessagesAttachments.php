<?php


namespace Google\Service\HangoutsChat\Resource;

use Google\Service\HangoutsChat\Attachment;


class SpacesMessagesAttachments extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Attachment::class);
  }
}


class_alias(SpacesMessagesAttachments::class, 'Google_Service_HangoutsChat_Resource_SpacesMessagesAttachments');
