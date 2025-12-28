<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2InfoTypeSummary extends \Google\Model
{
  
  public $estimatedPrevalence;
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
  
  public function setInfoType(GooglePrivacyDlpV2InfoType $infoType)
  {
    $this->infoType = $infoType;
  }
  
  public function getInfoType()
  {
    return $this->infoType;
  }
}


class_alias(GooglePrivacyDlpV2InfoTypeSummary::class, 'Google_Service_DLP_GooglePrivacyDlpV2InfoTypeSummary');
