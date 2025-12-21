<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2InfoTypeStats extends \Google\Model
{
  
  public $count;
  protected $infoTypeType = GooglePrivacyDlpV2InfoType::class;
  protected $infoTypeDataType = '';

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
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


class_alias(GooglePrivacyDlpV2InfoTypeStats::class, 'Google_Service_DLP_GooglePrivacyDlpV2InfoTypeStats');
