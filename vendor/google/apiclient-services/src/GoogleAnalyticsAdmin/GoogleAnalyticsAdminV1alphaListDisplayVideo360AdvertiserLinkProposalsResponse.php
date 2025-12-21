<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaListDisplayVideo360AdvertiserLinkProposalsResponse extends \Google\Collection
{
  protected $collection_key = 'displayVideo360AdvertiserLinkProposals';
  protected $displayVideo360AdvertiserLinkProposalsType = GoogleAnalyticsAdminV1alphaDisplayVideo360AdvertiserLinkProposal::class;
  protected $displayVideo360AdvertiserLinkProposalsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDisplayVideo360AdvertiserLinkProposals($displayVideo360AdvertiserLinkProposals)
  {
    $this->displayVideo360AdvertiserLinkProposals = $displayVideo360AdvertiserLinkProposals;
  }
  
  public function getDisplayVideo360AdvertiserLinkProposals()
  {
    return $this->displayVideo360AdvertiserLinkProposals;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaListDisplayVideo360AdvertiserLinkProposalsResponse::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaListDisplayVideo360AdvertiserLinkProposalsResponse');
