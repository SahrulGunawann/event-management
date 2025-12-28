<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\CampaignCreativeAssociation;
use Google\Service\Dfareporting\CampaignCreativeAssociationsListResponse;


class CampaignCreativeAssociations extends \Google\Service\Resource
{
  
  public function insert($profileId, $campaignId, CampaignCreativeAssociation $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'campaignId' => $campaignId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], CampaignCreativeAssociation::class);
  }
  
  public function listCampaignCreativeAssociations($profileId, $campaignId, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'campaignId' => $campaignId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], CampaignCreativeAssociationsListResponse::class);
  }
}


class_alias(CampaignCreativeAssociations::class, 'Google_Service_Dfareporting_Resource_CampaignCreativeAssociations');
