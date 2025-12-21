<?php


namespace Google\Service\ShoppingContent;

class DatafeedTarget extends \Google\Collection
{
  protected $collection_key = 'targetCountries';
  
  public $country;
  
  public $excludedDestinations;
  
  public $feedLabel;
  
  public $includedDestinations;
  
  public $language;
  
  public $targetCountries;

  
  public function setCountry($country)
  {
    $this->country = $country;
  }
  
  public function getCountry()
  {
    return $this->country;
  }
  
  public function setExcludedDestinations($excludedDestinations)
  {
    $this->excludedDestinations = $excludedDestinations;
  }
  
  public function getExcludedDestinations()
  {
    return $this->excludedDestinations;
  }
  
  public function setFeedLabel($feedLabel)
  {
    $this->feedLabel = $feedLabel;
  }
  
  public function getFeedLabel()
  {
    return $this->feedLabel;
  }
  
  public function setIncludedDestinations($includedDestinations)
  {
    $this->includedDestinations = $includedDestinations;
  }
  
  public function getIncludedDestinations()
  {
    return $this->includedDestinations;
  }
  
  public function setLanguage($language)
  {
    $this->language = $language;
  }
  
  public function getLanguage()
  {
    return $this->language;
  }
  
  public function setTargetCountries($targetCountries)
  {
    $this->targetCountries = $targetCountries;
  }
  
  public function getTargetCountries()
  {
    return $this->targetCountries;
  }
}


class_alias(DatafeedTarget::class, 'Google_Service_ShoppingContent_DatafeedTarget');
