<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\LanguagesListResponse;


class Languages extends \Google\Service\Resource
{
  
  public function listLanguages($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], LanguagesListResponse::class);
  }
}


class_alias(Languages::class, 'Google_Service_Dfareporting_Resource_Languages');
