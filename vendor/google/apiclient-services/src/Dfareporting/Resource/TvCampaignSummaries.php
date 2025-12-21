<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\TvCampaignSummariesListResponse;


class TvCampaignSummaries extends \Google\Service\Resource
{
  
  public function listTvCampaignSummaries($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], TvCampaignSummariesListResponse::class);
  }
}


class_alias(TvCampaignSummaries::class, 'Google_Service_Dfareporting_Resource_TvCampaignSummaries');
