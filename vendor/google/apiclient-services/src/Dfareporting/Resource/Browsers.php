<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\BrowsersListResponse;


class Browsers extends \Google\Service\Resource
{
  
  public function listBrowsers($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], BrowsersListResponse::class);
  }
}


class_alias(Browsers::class, 'Google_Service_Dfareporting_Resource_Browsers');
