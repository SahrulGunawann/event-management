<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2FileStoreInfoTypeSummary extends \Google\Model
{
  protected $infoTypeType = GooglePrivacyDlpV2InfoType::class;
  protected $infoTypeDataType = '';

  
  public function setInfoType(GooglePrivacyDlpV2InfoType $infoType)
  {
    $this->infoType = $infoType;
  }
  
  public function getInfoType()
  {
    return $this->infoType;
  }
}


class_alias(GooglePrivacyDlpV2FileStoreInfoTypeSummary::class, 'Google_Service_DLP_GooglePrivacyDlpV2FileStoreInfoTypeSummary');
