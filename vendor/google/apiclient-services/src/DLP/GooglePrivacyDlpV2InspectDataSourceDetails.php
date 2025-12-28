<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2InspectDataSourceDetails extends \Google\Model
{
  protected $requestedOptionsType = GooglePrivacyDlpV2RequestedOptions::class;
  protected $requestedOptionsDataType = '';
  protected $resultType = GooglePrivacyDlpV2Result::class;
  protected $resultDataType = '';

  
  public function setRequestedOptions(GooglePrivacyDlpV2RequestedOptions $requestedOptions)
  {
    $this->requestedOptions = $requestedOptions;
  }
  
  public function getRequestedOptions()
  {
    return $this->requestedOptions;
  }
  
  public function setResult(GooglePrivacyDlpV2Result $result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
}


class_alias(GooglePrivacyDlpV2InspectDataSourceDetails::class, 'Google_Service_DLP_GooglePrivacyDlpV2InspectDataSourceDetails');
