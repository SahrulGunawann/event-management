<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ImageRedactionConfig extends \Google\Model
{
  protected $infoTypeType = GooglePrivacyDlpV2InfoType::class;
  protected $infoTypeDataType = '';
  
  public $redactAllText;
  protected $redactionColorType = GooglePrivacyDlpV2Color::class;
  protected $redactionColorDataType = '';

  
  public function setInfoType(GooglePrivacyDlpV2InfoType $infoType)
  {
    $this->infoType = $infoType;
  }
  
  public function getInfoType()
  {
    return $this->infoType;
  }
  
  public function setRedactAllText($redactAllText)
  {
    $this->redactAllText = $redactAllText;
  }
  
  public function getRedactAllText()
  {
    return $this->redactAllText;
  }
  
  public function setRedactionColor(GooglePrivacyDlpV2Color $redactionColor)
  {
    $this->redactionColor = $redactionColor;
  }
  
  public function getRedactionColor()
  {
    return $this->redactionColor;
  }
}


class_alias(GooglePrivacyDlpV2ImageRedactionConfig::class, 'Google_Service_DLP_GooglePrivacyDlpV2ImageRedactionConfig');
