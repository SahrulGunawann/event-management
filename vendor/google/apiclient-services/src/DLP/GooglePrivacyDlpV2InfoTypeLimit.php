<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2InfoTypeLimit extends \Google\Model
{
  protected $infoTypeType = GooglePrivacyDlpV2InfoType::class;
  protected $infoTypeDataType = '';
  
  public $maxFindings;

  
  public function setInfoType(GooglePrivacyDlpV2InfoType $infoType)
  {
    $this->infoType = $infoType;
  }
  
  public function getInfoType()
  {
    return $this->infoType;
  }
  
  public function setMaxFindings($maxFindings)
  {
    $this->maxFindings = $maxFindings;
  }
  
  public function getMaxFindings()
  {
    return $this->maxFindings;
  }
}


class_alias(GooglePrivacyDlpV2InfoTypeLimit::class, 'Google_Service_DLP_GooglePrivacyDlpV2InfoTypeLimit');
