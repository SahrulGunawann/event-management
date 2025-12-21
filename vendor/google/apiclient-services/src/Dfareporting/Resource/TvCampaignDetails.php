<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\TvCampaignDetail;


class TvCampaignDetails extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TvCampaignDetail::class);
  }
}


class_alias(TvCampaignDetails::class, 'Google_Service_Dfareporting_Resource_TvCampaignDetails');
