<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaChangeHistoryChangeChangeHistoryResource extends \Google\Model
{
  protected $accountType = GoogleAnalyticsAdminV1alphaAccount::class;
  protected $accountDataType = '';
  protected $attributionSettingsType = GoogleAnalyticsAdminV1alphaAttributionSettings::class;
  protected $attributionSettingsDataType = '';
  protected $conversionEventType = GoogleAnalyticsAdminV1alphaConversionEvent::class;
  protected $conversionEventDataType = '';
  protected $customDimensionType = GoogleAnalyticsAdminV1alphaCustomDimension::class;
  protected $customDimensionDataType = '';
  protected $customMetricType = GoogleAnalyticsAdminV1alphaCustomMetric::class;
  protected $customMetricDataType = '';
  protected $dataRetentionSettingsType = GoogleAnalyticsAdminV1alphaDataRetentionSettings::class;
  protected $dataRetentionSettingsDataType = '';
  protected $dataStreamType = GoogleAnalyticsAdminV1alphaDataStream::class;
  protected $dataStreamDataType = '';
  protected $displayVideo360AdvertiserLinkType = GoogleAnalyticsAdminV1alphaDisplayVideo360AdvertiserLink::class;
  protected $displayVideo360AdvertiserLinkDataType = '';
  protected $displayVideo360AdvertiserLinkProposalType = GoogleAnalyticsAdminV1alphaDisplayVideo360AdvertiserLinkProposal::class;
  protected $displayVideo360AdvertiserLinkProposalDataType = '';
  protected $expandedDataSetType = GoogleAnalyticsAdminV1alphaExpandedDataSet::class;
  protected $expandedDataSetDataType = '';
  protected $firebaseLinkType = GoogleAnalyticsAdminV1alphaFirebaseLink::class;
  protected $firebaseLinkDataType = '';
  protected $googleAdsLinkType = GoogleAnalyticsAdminV1alphaGoogleAdsLink::class;
  protected $googleAdsLinkDataType = '';
  protected $googleSignalsSettingsType = GoogleAnalyticsAdminV1alphaGoogleSignalsSettings::class;
  protected $googleSignalsSettingsDataType = '';
  protected $measurementProtocolSecretType = GoogleAnalyticsAdminV1alphaMeasurementProtocolSecret::class;
  protected $measurementProtocolSecretDataType = '';
  protected $propertyType = GoogleAnalyticsAdminV1alphaProperty::class;
  protected $propertyDataType = '';
  protected $searchAds360LinkType = GoogleAnalyticsAdminV1alphaSearchAds360Link::class;
  protected $searchAds360LinkDataType = '';

  
  public function setAccount(GoogleAnalyticsAdminV1alphaAccount $account)
  {
    $this->account = $account;
  }
  
  public function getAccount()
  {
    return $this->account;
  }
  
  public function setAttributionSettings(GoogleAnalyticsAdminV1alphaAttributionSettings $attributionSettings)
  {
    $this->attributionSettings = $attributionSettings;
  }
  
  public function getAttributionSettings()
  {
    return $this->attributionSettings;
  }
  
  public function setConversionEvent(GoogleAnalyticsAdminV1alphaConversionEvent $conversionEvent)
  {
    $this->conversionEvent = $conversionEvent;
  }
  
  public function getConversionEvent()
  {
    return $this->conversionEvent;
  }
  
  public function setCustomDimension(GoogleAnalyticsAdminV1alphaCustomDimension $customDimension)
  {
    $this->customDimension = $customDimension;
  }
  
  public function getCustomDimension()
  {
    return $this->customDimension;
  }
  
  public function setCustomMetric(GoogleAnalyticsAdminV1alphaCustomMetric $customMetric)
  {
    $this->customMetric = $customMetric;
  }
  
  public function getCustomMetric()
  {
    return $this->customMetric;
  }
  
  public function setDataRetentionSettings(GoogleAnalyticsAdminV1alphaDataRetentionSettings $dataRetentionSettings)
  {
    $this->dataRetentionSettings = $dataRetentionSettings;
  }
  
  public function getDataRetentionSettings()
  {
    return $this->dataRetentionSettings;
  }
  
  public function setDataStream(GoogleAnalyticsAdminV1alphaDataStream $dataStream)
  {
    $this->dataStream = $dataStream;
  }
  
  public function getDataStream()
  {
    return $this->dataStream;
  }
  
  public function setDisplayVideo360AdvertiserLink(GoogleAnalyticsAdminV1alphaDisplayVideo360AdvertiserLink $displayVideo360AdvertiserLink)
  {
    $this->displayVideo360AdvertiserLink = $displayVideo360AdvertiserLink;
  }
  
  public function getDisplayVideo360AdvertiserLink()
  {
    return $this->displayVideo360AdvertiserLink;
  }
  
  public function setDisplayVideo360AdvertiserLinkProposal(GoogleAnalyticsAdminV1alphaDisplayVideo360AdvertiserLinkProposal $displayVideo360AdvertiserLinkProposal)
  {
    $this->displayVideo360AdvertiserLinkProposal = $displayVideo360AdvertiserLinkProposal;
  }
  
  public function getDisplayVideo360AdvertiserLinkProposal()
  {
    return $this->displayVideo360AdvertiserLinkProposal;
  }
  
  public function setExpandedDataSet(GoogleAnalyticsAdminV1alphaExpandedDataSet $expandedDataSet)
  {
    $this->expandedDataSet = $expandedDataSet;
  }
  
  public function getExpandedDataSet()
  {
    return $this->expandedDataSet;
  }
  
  public function setFirebaseLink(GoogleAnalyticsAdminV1alphaFirebaseLink $firebaseLink)
  {
    $this->firebaseLink = $firebaseLink;
  }
  
  public function getFirebaseLink()
  {
    return $this->firebaseLink;
  }
  
  public function setGoogleAdsLink(GoogleAnalyticsAdminV1alphaGoogleAdsLink $googleAdsLink)
  {
    $this->googleAdsLink = $googleAdsLink;
  }
  
  public function getGoogleAdsLink()
  {
    return $this->googleAdsLink;
  }
  
  public function setGoogleSignalsSettings(GoogleAnalyticsAdminV1alphaGoogleSignalsSettings $googleSignalsSettings)
  {
    $this->googleSignalsSettings = $googleSignalsSettings;
  }
  
  public function getGoogleSignalsSettings()
  {
    return $this->googleSignalsSettings;
  }
  
  public function setMeasurementProtocolSecret(GoogleAnalyticsAdminV1alphaMeasurementProtocolSecret $measurementProtocolSecret)
  {
    $this->measurementProtocolSecret = $measurementProtocolSecret;
  }
  
  public function getMeasurementProtocolSecret()
  {
    return $this->measurementProtocolSecret;
  }
  
  public function setProperty(GoogleAnalyticsAdminV1alphaProperty $property)
  {
    $this->property = $property;
  }
  
  public function getProperty()
  {
    return $this->property;
  }
  
  public function setSearchAds360Link(GoogleAnalyticsAdminV1alphaSearchAds360Link $searchAds360Link)
  {
    $this->searchAds360Link = $searchAds360Link;
  }
  
  public function getSearchAds360Link()
  {
    return $this->searchAds360Link;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaChangeHistoryChangeChangeHistoryResource::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaChangeHistoryChangeChangeHistoryResource');
