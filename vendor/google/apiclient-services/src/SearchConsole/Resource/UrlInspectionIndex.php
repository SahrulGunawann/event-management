<?php


namespace Google\Service\SearchConsole\Resource;

use Google\Service\SearchConsole\InspectUrlIndexRequest;
use Google\Service\SearchConsole\InspectUrlIndexResponse;


class UrlInspectionIndex extends \Google\Service\Resource
{
  
  public function inspect(InspectUrlIndexRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('inspect', [$params], InspectUrlIndexResponse::class);
  }
}


class_alias(UrlInspectionIndex::class, 'Google_Service_SearchConsole_Resource_UrlInspectionIndex');
