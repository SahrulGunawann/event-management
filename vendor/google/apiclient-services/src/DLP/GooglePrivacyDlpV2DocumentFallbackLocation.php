<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DocumentFallbackLocation extends \Google\Model
{
  protected $globalProcessingType = GooglePrivacyDlpV2GlobalProcessing::class;
  protected $globalProcessingDataType = '';
  protected $multiRegionProcessingType = GooglePrivacyDlpV2MultiRegionProcessing::class;
  protected $multiRegionProcessingDataType = '';

  
  public function setGlobalProcessing(GooglePrivacyDlpV2GlobalProcessing $globalProcessing)
  {
    $this->globalProcessing = $globalProcessing;
  }
  
  public function getGlobalProcessing()
  {
    return $this->globalProcessing;
  }
  
  public function setMultiRegionProcessing(GooglePrivacyDlpV2MultiRegionProcessing $multiRegionProcessing)
  {
    $this->multiRegionProcessing = $multiRegionProcessing;
  }
  
  public function getMultiRegionProcessing()
  {
    return $this->multiRegionProcessing;
  }
}


class_alias(GooglePrivacyDlpV2DocumentFallbackLocation::class, 'Google_Service_DLP_GooglePrivacyDlpV2DocumentFallbackLocation');
