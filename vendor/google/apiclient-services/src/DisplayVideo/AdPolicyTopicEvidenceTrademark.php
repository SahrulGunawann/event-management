<?php


namespace Google\Service\DisplayVideo;

class AdPolicyTopicEvidenceTrademark extends \Google\Collection
{
  protected $collection_key = 'countryRestrictions';
  protected $countryRestrictionsType = AdPolicyCriterionRestriction::class;
  protected $countryRestrictionsDataType = 'array';
  
  public $owner;
  
  public $term;

  
  public function setCountryRestrictions($countryRestrictions)
  {
    $this->countryRestrictions = $countryRestrictions;
  }
  
  public function getCountryRestrictions()
  {
    return $this->countryRestrictions;
  }
  
  public function setOwner($owner)
  {
    $this->owner = $owner;
  }
  
  public function getOwner()
  {
    return $this->owner;
  }
  
  public function setTerm($term)
  {
    $this->term = $term;
  }
  
  public function getTerm()
  {
    return $this->term;
  }
}


class_alias(AdPolicyTopicEvidenceTrademark::class, 'Google_Service_DisplayVideo_AdPolicyTopicEvidenceTrademark');
