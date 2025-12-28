<?php


namespace Google\Service\ShoppingContent;

class Account extends \Google\Collection
{
  protected $collection_key = 'youtubeChannelLinks';
  
  public $accountManagement;
  protected $adsLinksType = AccountAdsLink::class;
  protected $adsLinksDataType = 'array';
  
  public $adultContent;
  protected $automaticImprovementsType = AccountAutomaticImprovements::class;
  protected $automaticImprovementsDataType = '';
  
  public $automaticLabelIds;
  protected $businessIdentityType = AccountBusinessIdentity::class;
  protected $businessIdentityDataType = '';
  protected $businessInformationType = AccountBusinessInformation::class;
  protected $businessInformationDataType = '';
  protected $conversionSettingsType = AccountConversionSettings::class;
  protected $conversionSettingsDataType = '';
  
  public $cssId;
  protected $googleMyBusinessLinkType = AccountGoogleMyBusinessLink::class;
  protected $googleMyBusinessLinkDataType = '';
  
  public $id;
  
  public $kind;
  
  public $labelIds;
  
  public $name;
  
  public $sellerId;
  protected $usersType = AccountUser::class;
  protected $usersDataType = 'array';
  
  public $websiteUrl;
  protected $youtubeChannelLinksType = AccountYouTubeChannelLink::class;
  protected $youtubeChannelLinksDataType = 'array';

  
  public function setAccountManagement($accountManagement)
  {
    $this->accountManagement = $accountManagement;
  }
  
  public function getAccountManagement()
  {
    return $this->accountManagement;
  }
  
  public function setAdsLinks($adsLinks)
  {
    $this->adsLinks = $adsLinks;
  }
  
  public function getAdsLinks()
  {
    return $this->adsLinks;
  }
  
  public function setAdultContent($adultContent)
  {
    $this->adultContent = $adultContent;
  }
  
  public function getAdultContent()
  {
    return $this->adultContent;
  }
  
  public function setAutomaticImprovements(AccountAutomaticImprovements $automaticImprovements)
  {
    $this->automaticImprovements = $automaticImprovements;
  }
  
  public function getAutomaticImprovements()
  {
    return $this->automaticImprovements;
  }
  
  public function setAutomaticLabelIds($automaticLabelIds)
  {
    $this->automaticLabelIds = $automaticLabelIds;
  }
  
  public function getAutomaticLabelIds()
  {
    return $this->automaticLabelIds;
  }
  
  public function setBusinessIdentity(AccountBusinessIdentity $businessIdentity)
  {
    $this->businessIdentity = $businessIdentity;
  }
  
  public function getBusinessIdentity()
  {
    return $this->businessIdentity;
  }
  
  public function setBusinessInformation(AccountBusinessInformation $businessInformation)
  {
    $this->businessInformation = $businessInformation;
  }
  
  public function getBusinessInformation()
  {
    return $this->businessInformation;
  }
  
  public function setConversionSettings(AccountConversionSettings $conversionSettings)
  {
    $this->conversionSettings = $conversionSettings;
  }
  
  public function getConversionSettings()
  {
    return $this->conversionSettings;
  }
  
  public function setCssId($cssId)
  {
    $this->cssId = $cssId;
  }
  
  public function getCssId()
  {
    return $this->cssId;
  }
  
  public function setGoogleMyBusinessLink(AccountGoogleMyBusinessLink $googleMyBusinessLink)
  {
    $this->googleMyBusinessLink = $googleMyBusinessLink;
  }
  
  public function getGoogleMyBusinessLink()
  {
    return $this->googleMyBusinessLink;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLabelIds($labelIds)
  {
    $this->labelIds = $labelIds;
  }
  
  public function getLabelIds()
  {
    return $this->labelIds;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSellerId($sellerId)
  {
    $this->sellerId = $sellerId;
  }
  
  public function getSellerId()
  {
    return $this->sellerId;
  }
  
  public function setUsers($users)
  {
    $this->users = $users;
  }
  
  public function getUsers()
  {
    return $this->users;
  }
  
  public function setWebsiteUrl($websiteUrl)
  {
    $this->websiteUrl = $websiteUrl;
  }
  
  public function getWebsiteUrl()
  {
    return $this->websiteUrl;
  }
  
  public function setYoutubeChannelLinks($youtubeChannelLinks)
  {
    $this->youtubeChannelLinks = $youtubeChannelLinks;
  }
  
  public function getYoutubeChannelLinks()
  {
    return $this->youtubeChannelLinks;
  }
}


class_alias(Account::class, 'Google_Service_ShoppingContent_Account');
