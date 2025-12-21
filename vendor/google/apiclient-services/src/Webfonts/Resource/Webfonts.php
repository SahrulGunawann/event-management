<?php


namespace Google\Service\Webfonts\Resource;

use Google\Service\Webfonts\WebfontList;


class Webfonts extends \Google\Service\Resource
{
  
  public function listWebfonts($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], WebfontList::class);
  }
}


class_alias(Webfonts::class, 'Google_Service_Webfonts_Resource_Webfonts');
