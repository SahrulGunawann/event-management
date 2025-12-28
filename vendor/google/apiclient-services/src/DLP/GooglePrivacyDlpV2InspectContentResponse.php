<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2InspectContentResponse extends \Google\Model
{
  protected $resultType = GooglePrivacyDlpV2InspectResult::class;
  protected $resultDataType = '';

  
  public function setResult(GooglePrivacyDlpV2InspectResult $result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
}


class_alias(GooglePrivacyDlpV2InspectContentResponse::class, 'Google_Service_DLP_GooglePrivacyDlpV2InspectContentResponse');
