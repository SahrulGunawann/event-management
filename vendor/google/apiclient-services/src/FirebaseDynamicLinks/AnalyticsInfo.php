<?php


namespace Google\Service\FirebaseDynamicLinks;

class AnalyticsInfo extends \Google\Model
{
  protected $googlePlayAnalyticsType = GooglePlayAnalytics::class;
  protected $googlePlayAnalyticsDataType = '';
  protected $itunesConnectAnalyticsType = ITunesConnectAnalytics::class;
  protected $itunesConnectAnalyticsDataType = '';

  
  public function setGooglePlayAnalytics(GooglePlayAnalytics $googlePlayAnalytics)
  {
    $this->googlePlayAnalytics = $googlePlayAnalytics;
  }
  
  public function getGooglePlayAnalytics()
  {
    return $this->googlePlayAnalytics;
  }
  
  public function setItunesConnectAnalytics(ITunesConnectAnalytics $itunesConnectAnalytics)
  {
    $this->itunesConnectAnalytics = $itunesConnectAnalytics;
  }
  
  public function getItunesConnectAnalytics()
  {
    return $this->itunesConnectAnalytics;
  }
}


class_alias(AnalyticsInfo::class, 'Google_Service_FirebaseDynamicLinks_AnalyticsInfo');
