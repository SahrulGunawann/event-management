<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\SearchListResponse;


class Search extends \Google\Service\Resource
{
  
  public function listSearch($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], SearchListResponse::class);
  }
}


class_alias(Search::class, 'Google_Service_YouTube_Resource_Search');
