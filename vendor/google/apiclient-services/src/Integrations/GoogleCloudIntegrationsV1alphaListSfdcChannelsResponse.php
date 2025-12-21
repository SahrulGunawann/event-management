<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaListSfdcChannelsResponse extends \Google\Collection
{
  protected $collection_key = 'sfdcChannels';
  
  public $nextPageToken;
  protected $sfdcChannelsType = GoogleCloudIntegrationsV1alphaSfdcChannel::class;
  protected $sfdcChannelsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSfdcChannels($sfdcChannels)
  {
    $this->sfdcChannels = $sfdcChannels;
  }
  
  public function getSfdcChannels()
  {
    return $this->sfdcChannels;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaListSfdcChannelsResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaListSfdcChannelsResponse');
