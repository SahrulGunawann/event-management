<?php


namespace Google\Service\Keep\Resource;

use Google\Service\Keep\Attachment;


class Media extends \Google\Service\Resource
{
  
  public function download($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('download', [$params], Attachment::class);
  }
}


class_alias(Media::class, 'Google_Service_Keep_Resource_Media');
