<?php


namespace Google\Service\DisplayVideo;

class AdPolicyCriterionRestriction extends \Google\Model
{
  
  public $countryCriterionId;
  
  public $countryLabel;

  
  public function setCountryCriterionId($countryCriterionId)
  {
    $this->countryCriterionId = $countryCriterionId;
  }
  
  public function getCountryCriterionId()
  {
    return $this->countryCriterionId;
  }
  
  public function setCountryLabel($countryLabel)
  {
    $this->countryLabel = $countryLabel;
  }
  
  public function getCountryLabel()
  {
    return $this->countryLabel;
  }
}


class_alias(AdPolicyCriterionRestriction::class, 'Google_Service_DisplayVideo_AdPolicyCriterionRestriction');
