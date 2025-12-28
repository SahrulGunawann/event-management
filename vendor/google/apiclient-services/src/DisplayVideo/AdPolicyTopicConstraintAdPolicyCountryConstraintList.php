<?php


namespace Google\Service\DisplayVideo;

class AdPolicyTopicConstraintAdPolicyCountryConstraintList extends \Google\Collection
{
  protected $collection_key = 'countries';
  protected $countriesType = AdPolicyCriterionRestriction::class;
  protected $countriesDataType = 'array';

  
  public function setCountries($countries)
  {
    $this->countries = $countries;
  }
  
  public function getCountries()
  {
    return $this->countries;
  }
}


class_alias(AdPolicyTopicConstraintAdPolicyCountryConstraintList::class, 'Google_Service_DisplayVideo_AdPolicyTopicConstraintAdPolicyCountryConstraintList');
