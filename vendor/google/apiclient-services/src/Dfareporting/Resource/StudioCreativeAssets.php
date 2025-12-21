<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\DfareportingStudioCreativeAssetsInsertRequest;
use Google\Service\Dfareporting\StudioCreativeAssetsResponse;


class StudioCreativeAssets extends \Google\Service\Resource
{
  
  public function insert(DfareportingStudioCreativeAssetsInsertRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], StudioCreativeAssetsResponse::class);
  }
}


class_alias(StudioCreativeAssets::class, 'Google_Service_Dfareporting_Resource_StudioCreativeAssets');
