<?php


namespace Google\Service\DisplayVideo;

class AdPolicyTopicEvidence extends \Google\Model
{
  protected $counterfeitType = AdPolicyTopicEvidenceCounterfeit::class;
  protected $counterfeitDataType = '';
  protected $destinationMismatchType = AdPolicyTopicEvidenceDestinationMismatch::class;
  protected $destinationMismatchDataType = '';
  protected $destinationNotWorkingType = AdPolicyTopicEvidenceDestinationNotWorking::class;
  protected $destinationNotWorkingDataType = '';
  protected $destinationTextListType = AdPolicyTopicEvidenceDestinationTextList::class;
  protected $destinationTextListDataType = '';
  
  public $httpCode;
  
  public $languageCode;
  protected $legalRemovalType = AdPolicyTopicEvidenceLegalRemoval::class;
  protected $legalRemovalDataType = '';
  protected $regionalRequirementsType = AdPolicyTopicEvidenceRegionalRequirements::class;
  protected $regionalRequirementsDataType = '';
  protected $textListType = AdPolicyTopicEvidenceTextList::class;
  protected $textListDataType = '';
  protected $trademarkType = AdPolicyTopicEvidenceTrademark::class;
  protected $trademarkDataType = '';
  protected $websiteListType = AdPolicyTopicEvidenceWebsiteList::class;
  protected $websiteListDataType = '';

  
  public function setCounterfeit(AdPolicyTopicEvidenceCounterfeit $counterfeit)
  {
    $this->counterfeit = $counterfeit;
  }
  
  public function getCounterfeit()
  {
    return $this->counterfeit;
  }
  
  public function setDestinationMismatch(AdPolicyTopicEvidenceDestinationMismatch $destinationMismatch)
  {
    $this->destinationMismatch = $destinationMismatch;
  }
  
  public function getDestinationMismatch()
  {
    return $this->destinationMismatch;
  }
  
  public function setDestinationNotWorking(AdPolicyTopicEvidenceDestinationNotWorking $destinationNotWorking)
  {
    $this->destinationNotWorking = $destinationNotWorking;
  }
  
  public function getDestinationNotWorking()
  {
    return $this->destinationNotWorking;
  }
  
  public function setDestinationTextList(AdPolicyTopicEvidenceDestinationTextList $destinationTextList)
  {
    $this->destinationTextList = $destinationTextList;
  }
  
  public function getDestinationTextList()
  {
    return $this->destinationTextList;
  }
  
  public function setHttpCode($httpCode)
  {
    $this->httpCode = $httpCode;
  }
  
  public function getHttpCode()
  {
    return $this->httpCode;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setLegalRemoval(AdPolicyTopicEvidenceLegalRemoval $legalRemoval)
  {
    $this->legalRemoval = $legalRemoval;
  }
  
  public function getLegalRemoval()
  {
    return $this->legalRemoval;
  }
  
  public function setRegionalRequirements(AdPolicyTopicEvidenceRegionalRequirements $regionalRequirements)
  {
    $this->regionalRequirements = $regionalRequirements;
  }
  
  public function getRegionalRequirements()
  {
    return $this->regionalRequirements;
  }
  
  public function setTextList(AdPolicyTopicEvidenceTextList $textList)
  {
    $this->textList = $textList;
  }
  
  public function getTextList()
  {
    return $this->textList;
  }
  
  public function setTrademark(AdPolicyTopicEvidenceTrademark $trademark)
  {
    $this->trademark = $trademark;
  }
  
  public function getTrademark()
  {
    return $this->trademark;
  }
  
  public function setWebsiteList(AdPolicyTopicEvidenceWebsiteList $websiteList)
  {
    $this->websiteList = $websiteList;
  }
  
  public function getWebsiteList()
  {
    return $this->websiteList;
  }
}


class_alias(AdPolicyTopicEvidence::class, 'Google_Service_DisplayVideo_AdPolicyTopicEvidence');
