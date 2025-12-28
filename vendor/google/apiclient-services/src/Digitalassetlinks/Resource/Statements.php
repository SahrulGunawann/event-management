<?php


namespace Google\Service\Digitalassetlinks\Resource;

use Google\Service\Digitalassetlinks\ListResponse;


class Statements extends \Google\Service\Resource
{
  
  public function listStatements($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListResponse::class);
  }
}


class_alias(Statements::class, 'Google_Service_Digitalassetlinks_Resource_Statements');
