<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaDisplayVideo360AdvertiserLinkProposal extends \Google\Model
{
  
  public $adsPersonalizationEnabled;
  
  public $advertiserDisplayName;
  
  public $advertiserId;
  
  public $campaignDataSharingEnabled;
  
  public $costDataSharingEnabled;
  protected $linkProposalStatusDetailsType = GoogleAnalyticsAdminV1alphaLinkProposalStatusDetails::class;
  protected $linkProposalStatusDetailsDataType = '';
  
  public $name;
  
  public $validationEmail;

  
  public function setAdsPersonalizationEnabled($adsPersonalizationEnabled)
  {
    $this->adsPersonalizationEnabled = $adsPersonalizationEnabled;
  }
  
  public function getAdsPersonalizationEnabled()
  {
    return $this->adsPersonalizationEnabled;
  }
  
  public function setAdvertiserDisplayName($advertiserDisplayName)
  {
    $this->advertiserDisplayName = $advertiserDisplayName;
  }
  
  public function getAdvertiserDisplayName()
  {
    return $this->advertiserDisplayName;
  }
  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setCampaignDataSharingEnabled($campaignDataSharingEnabled)
  {
    $this->campaignDataSharingEnabled = $campaignDataSharingEnabled;
  }
  
  public function getCampaignDataSharingEnabled()
  {
    return $this->campaignDataSharingEnabled;
  }
  
  public function setCostDataSharingEnabled($costDataSharingEnabled)
  {
    $this->costDataSharingEnabled = $costDataSharingEnabled;
  }
  
  public function getCostDataSharingEnabled()
  {
    return $this->costDataSharingEnabled;
  }
  
  public function setLinkProposalStatusDetails(GoogleAnalyticsAdminV1alphaLinkProposalStatusDetails $linkProposalStatusDetails)
  {
    $this->linkProposalStatusDetails = $linkProposalStatusDetails;
  }
  
  public function getLinkProposalStatusDetails()
  {
    return $this->linkProposalStatusDetails;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setValidationEmail($validationEmail)
  {
    $this->validationEmail = $validationEmail;
  }
  
  public function getValidationEmail()
  {
    return $this->validationEmail;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaDisplayVideo360AdvertiserLinkProposal::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaDisplayVideo360AdvertiserLinkProposal');
