<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2SaveFindings extends \Google\Model
{
  protected $outputConfigType = GooglePrivacyDlpV2OutputStorageConfig::class;
  protected $outputConfigDataType = '';

  
  public function setOutputConfig(GooglePrivacyDlpV2OutputStorageConfig $outputConfig)
  {
    $this->outputConfig = $outputConfig;
  }
  
  public function getOutputConfig()
  {
    return $this->outputConfig;
  }
}


class_alias(GooglePrivacyDlpV2SaveFindings::class, 'Google_Service_DLP_GooglePrivacyDlpV2SaveFindings');
