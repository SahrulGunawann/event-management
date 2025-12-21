<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2OtherInfoTypeSummary extends \Google\Model
{
  
  public $estimatedPrevalence;
  
  public $excludedFromAnalysis;
  protected $infoTypeType = GooglePrivacyDlpV2InfoType::class;
  protected $infoTypeDataType = '';

  
  public function setEstimatedPrevalence($estimatedPrevalence)
  {
    $this->estimatedPrevalence = $estimatedPrevalence;
  }
  
  public function getEstimatedPrevalence()
  {
    return $this->estimatedPrevalence;
  }
  
  public function setExcludedFromAnalysis($excludedFromAnalysis)
  {
    $this->excludedFromAnalysis = $excludedFromAnalysis;
  }
  
  public function getExcludedFromAnalysis()
  {
    return $this->excludedFromAnalysis;
  }
  
  public function setInfoType(GooglePrivacyDlpV2InfoType $infoType)
  {
    $this->infoType = $infoType;
  }
  
  public function getInfoType()
  {
    return $this->infoType;
  }
}


class_alias(GooglePrivacyDlpV2OtherInfoTypeSummary::class, 'Google_Service_DLP_GooglePrivacyDlpV2OtherInfoTypeSummary');
