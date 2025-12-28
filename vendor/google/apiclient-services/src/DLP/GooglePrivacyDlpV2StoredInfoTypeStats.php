<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2StoredInfoTypeStats extends \Google\Model
{
  protected $largeCustomDictionaryType = GooglePrivacyDlpV2LargeCustomDictionaryStats::class;
  protected $largeCustomDictionaryDataType = '';

  
  public function setLargeCustomDictionary(GooglePrivacyDlpV2LargeCustomDictionaryStats $largeCustomDictionary)
  {
    $this->largeCustomDictionary = $largeCustomDictionary;
  }
  
  public function getLargeCustomDictionary()
  {
    return $this->largeCustomDictionary;
  }
}


class_alias(GooglePrivacyDlpV2StoredInfoTypeStats::class, 'Google_Service_DLP_GooglePrivacyDlpV2StoredInfoTypeStats');
