<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2RedactImageResponse extends \Google\Model
{
  
  public $extractedText;
  protected $inspectResultType = GooglePrivacyDlpV2InspectResult::class;
  protected $inspectResultDataType = '';
  
  public $redactedImage;

  
  public function setExtractedText($extractedText)
  {
    $this->extractedText = $extractedText;
  }
  
  public function getExtractedText()
  {
    return $this->extractedText;
  }
  
  public function setInspectResult(GooglePrivacyDlpV2InspectResult $inspectResult)
  {
    $this->inspectResult = $inspectResult;
  }
  
  public function getInspectResult()
  {
    return $this->inspectResult;
  }
  
  public function setRedactedImage($redactedImage)
  {
    $this->redactedImage = $redactedImage;
  }
  
  public function getRedactedImage()
  {
    return $this->redactedImage;
  }
}


class_alias(GooglePrivacyDlpV2RedactImageResponse::class, 'Google_Service_DLP_GooglePrivacyDlpV2RedactImageResponse');
