<?php


namespace Google\Service\Ideahub\Resource;

use Google\Service\Ideahub\GoogleSearchIdeahubV1alphaListIdeasResponse;


class Ideas extends \Google\Service\Resource
{
  
  public function listIdeas($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleSearchIdeahubV1alphaListIdeasResponse::class);
  }
}


class_alias(Ideas::class, 'Google_Service_Ideahub_Resource_Ideas');
