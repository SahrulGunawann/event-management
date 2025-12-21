<?php


namespace Google\Service\DisplayVideo;

class AdPolicyTopicEvidenceLegalRemoval extends \Google\Collection
{
  
  public const COMPLAINT_TYPE_AD_POLICY_TOPIC_EVIDENCE_LEGAL_REMOVAL_COMPLAINT_TYPE_UNKNOWN = 'AD_POLICY_TOPIC_EVIDENCE_LEGAL_REMOVAL_COMPLAINT_TYPE_UNKNOWN';
  
  public const COMPLAINT_TYPE_COPYRIGHT = 'COPYRIGHT';
  
  public const COMPLAINT_TYPE_COURT_ORDER = 'COURT_ORDER';
  
  public const COMPLAINT_TYPE_LOCAL_LEGAL = 'LOCAL_LEGAL';
  protected $collection_key = 'restrictedUris';
  
  public $complaintType;
  protected $countryRestrictionsType = AdPolicyCriterionRestriction::class;
  protected $countryRestrictionsDataType = 'array';
  protected $dmcaType = AdPolicyTopicEvidenceLegalRemovalDmca::class;
  protected $dmcaDataType = '';
  protected $localLegalType = AdPolicyTopicEvidenceLegalRemovalLocalLegal::class;
  protected $localLegalDataType = '';
  
  public $restrictedUris;

  
  public function setComplaintType($complaintType)
  {
    $this->complaintType = $complaintType;
  }
  
  public function getComplaintType()
  {
    return $this->complaintType;
  }
  
  public function setCountryRestrictions($countryRestrictions)
  {
    $this->countryRestrictions = $countryRestrictions;
  }
  
  public function getCountryRestrictions()
  {
    return $this->countryRestrictions;
  }
  
  public function setDmca(AdPolicyTopicEvidenceLegalRemovalDmca $dmca)
  {
    $this->dmca = $dmca;
  }
  
  public function getDmca()
  {
    return $this->dmca;
  }
  
  public function setLocalLegal(AdPolicyTopicEvidenceLegalRemovalLocalLegal $localLegal)
  {
    $this->localLegal = $localLegal;
  }
  
  public function getLocalLegal()
  {
    return $this->localLegal;
  }
  
  public function setRestrictedUris($restrictedUris)
  {
    $this->restrictedUris = $restrictedUris;
  }
  
  public function getRestrictedUris()
  {
    return $this->restrictedUris;
  }
}


class_alias(AdPolicyTopicEvidenceLegalRemoval::class, 'Google_Service_DisplayVideo_AdPolicyTopicEvidenceLegalRemoval');
