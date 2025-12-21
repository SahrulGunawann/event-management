<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\ConversionsBatchInsertRequest;
use Google\Service\Dfareporting\ConversionsBatchInsertResponse;
use Google\Service\Dfareporting\ConversionsBatchUpdateRequest;
use Google\Service\Dfareporting\ConversionsBatchUpdateResponse;


class Conversions extends \Google\Service\Resource
{
  
  public function batchinsert($profileId, ConversionsBatchInsertRequest $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchinsert', [$params], ConversionsBatchInsertResponse::class);
  }
  
  public function batchupdate($profileId, ConversionsBatchUpdateRequest $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchupdate', [$params], ConversionsBatchUpdateResponse::class);
  }
}


class_alias(Conversions::class, 'Google_Service_Dfareporting_Resource_Conversions');
