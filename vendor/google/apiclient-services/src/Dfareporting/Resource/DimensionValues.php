<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\DimensionValueList;
use Google\Service\Dfareporting\DimensionValueRequest;


class DimensionValues extends \Google\Service\Resource
{
  
  public function query($profileId, DimensionValueRequest $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('query', [$params], DimensionValueList::class);
  }
}


class_alias(DimensionValues::class, 'Google_Service_Dfareporting_Resource_DimensionValues');
