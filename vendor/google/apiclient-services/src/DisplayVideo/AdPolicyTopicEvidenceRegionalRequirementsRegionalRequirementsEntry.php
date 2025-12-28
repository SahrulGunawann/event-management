<?php


namespace Google\Service\DisplayVideo;

class AdPolicyTopicEvidenceRegionalRequirementsRegionalRequirementsEntry extends \Google\Collection
{
  protected $collection_key = 'countryRestrictions';
  protected $countryRestrictionsType = AdPolicyCriterionRestriction::class;
  protected $countryRestrictionsDataType = 'array';
  
  public $legalPolicy;

  
  public function setCountryRestrictions($countryRestrictions)
  {
    $this->countryRestrictions = $countryRestrictions;
  }
  
  public function getCountryRestrictions()
  {
    return $this->countryRestrictions;
  }
  
  public function setLegalPolicy($legalPolicy)
  {
    $this->legalPolicy = $legalPolicy;
  }
  
  public function getLegalPolicy()
  {
    return $this->legalPolicy;
  }
}


class_alias(AdPolicyTopicEvidenceRegionalRequirementsRegionalRequirementsEntry::class, 'Google_Service_DisplayVideo_AdPolicyTopicEvidenceRegionalRequirementsRegionalRequirementsEntry');
