<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1betaChangeHistoryChangeChangeHistoryResource extends \Google\Model
{
  protected $accountType = GoogleAnalyticsAdminV1betaAccount::class;
  protected $accountDataType = '';
  protected $conversionEventType = GoogleAnalyticsAdminV1betaConversionEvent::class;
  protected $conversionEventDataType = '';
  protected $dataRetentionSettingsType = GoogleAnalyticsAdminV1betaDataRetentionSettings::class;
  protected $dataRetentionSettingsDataType = '';
  protected $dataStreamType = GoogleAnalyticsAdminV1betaDataStream::class;
  protected $dataStreamDataType = '';
  protected $firebaseLinkType = GoogleAnalyticsAdminV1betaFirebaseLink::class;
  protected $firebaseLinkDataType = '';
  protected $googleAdsLinkType = GoogleAnalyticsAdminV1betaGoogleAdsLink::class;
  protected $googleAdsLinkDataType = '';
  protected $measurementProtocolSecretType = GoogleAnalyticsAdminV1betaMeasurementProtocolSecret::class;
  protected $measurementProtocolSecretDataType = '';
  protected $propertyType = GoogleAnalyticsAdminV1betaProperty::class;
  protected $propertyDataType = '';

  
  public function setAccount(GoogleAnalyticsAdminV1betaAccount $account)
  {
    $this->account = $account;
  }
  
  public function getAccount()
  {
    return $this->account;
  }
  
  public function setConversionEvent(GoogleAnalyticsAdminV1betaConversionEvent $conversionEvent)
  {
    $this->conversionEvent = $conversionEvent;
  }
  
  public function getConversionEvent()
  {
    return $this->conversionEvent;
  }
  
  public function setDataRetentionSettings(GoogleAnalyticsAdminV1betaDataRetentionSettings $dataRetentionSettings)
  {
    $this->dataRetentionSettings = $dataRetentionSettings;
  }
  
  public function getDataRetentionSettings()
  {
    return $this->dataRetentionSettings;
  }
  
  public function setDataStream(GoogleAnalyticsAdminV1betaDataStream $dataStream)
  {
    $this->dataStream = $dataStream;
  }
  
  public function getDataStream()
  {
    return $this->dataStream;
  }
  
  public function setFirebaseLink(GoogleAnalyticsAdminV1betaFirebaseLink $firebaseLink)
  {
    $this->firebaseLink = $firebaseLink;
  }
  
  public function getFirebaseLink()
  {
    return $this->firebaseLink;
  }
  
  public function setGoogleAdsLink(GoogleAnalyticsAdminV1betaGoogleAdsLink $googleAdsLink)
  {
    $this->googleAdsLink = $googleAdsLink;
  }
  
  public function getGoogleAdsLink()
  {
    return $this->googleAdsLink;
  }
  
  public function setMeasurementProtocolSecret(GoogleAnalyticsAdminV1betaMeasurementProtocolSecret $measurementProtocolSecret)
  {
    $this->measurementProtocolSecret = $measurementProtocolSecret;
  }
  
  public function getMeasurementProtocolSecret()
  {
    return $this->measurementProtocolSecret;
  }
  
  public function setProperty(GoogleAnalyticsAdminV1betaProperty $property)
  {
    $this->property = $property;
  }
  
  public function getProperty()
  {
    return $this->property;
  }
}


class_alias(GoogleAnalyticsAdminV1betaChangeHistoryChangeChangeHistoryResource::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1betaChangeHistoryChangeChangeHistoryResource');
