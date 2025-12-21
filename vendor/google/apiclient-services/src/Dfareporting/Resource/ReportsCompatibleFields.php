<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\CompatibleFields;
use Google\Service\Dfareporting\Report;


class ReportsCompatibleFields extends \Google\Service\Resource
{
  
  public function query($profileId, Report $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('query', [$params], CompatibleFields::class);
  }
}


class_alias(ReportsCompatibleFields::class, 'Google_Service_Dfareporting_Resource_ReportsCompatibleFields');
