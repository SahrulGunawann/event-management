<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2StoredInfoTypeConfig extends \Google\Model
{
  
  public $description;
  protected $dictionaryType = GooglePrivacyDlpV2Dictionary::class;
  protected $dictionaryDataType = '';
  
  public $displayName;
  protected $largeCustomDictionaryType = GooglePrivacyDlpV2LargeCustomDictionaryConfig::class;
  protected $largeCustomDictionaryDataType = '';
  protected $regexType = GooglePrivacyDlpV2Regex::class;
  protected $regexDataType = '';

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDictionary(GooglePrivacyDlpV2Dictionary $dictionary)
  {
    $this->dictionary = $dictionary;
  }
  
  public function getDictionary()
  {
    return $this->dictionary;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setLargeCustomDictionary(GooglePrivacyDlpV2LargeCustomDictionaryConfig $largeCustomDictionary)
  {
    $this->largeCustomDictionary = $largeCustomDictionary;
  }
  
  public function getLargeCustomDictionary()
  {
    return $this->largeCustomDictionary;
  }
  
  public function setRegex(GooglePrivacyDlpV2Regex $regex)
  {
    $this->regex = $regex;
  }
  
  public function getRegex()
  {
    return $this->regex;
  }
}


class_alias(GooglePrivacyDlpV2StoredInfoTypeConfig::class, 'Google_Service_DLP_GooglePrivacyDlpV2StoredInfoTypeConfig');
