<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1OcrConfigPremiumFeatures extends \Google\Model
{
  
  public $computeStyleInfo;
  
  public $enableMathOcr;
  
  public $enableSelectionMarkDetection;

  
  public function setComputeStyleInfo($computeStyleInfo)
  {
    $this->computeStyleInfo = $computeStyleInfo;
  }
  
  public function getComputeStyleInfo()
  {
    return $this->computeStyleInfo;
  }
  
  public function setEnableMathOcr($enableMathOcr)
  {
    $this->enableMathOcr = $enableMathOcr;
  }
  
  public function getEnableMathOcr()
  {
    return $this->enableMathOcr;
  }
  
  public function setEnableSelectionMarkDetection($enableSelectionMarkDetection)
  {
    $this->enableSelectionMarkDetection = $enableSelectionMarkDetection;
  }
  
  public function getEnableSelectionMarkDetection()
  {
    return $this->enableSelectionMarkDetection;
  }
}


class_alias(GoogleCloudDocumentaiV1OcrConfigPremiumFeatures::class, 'Google_Service_Document_GoogleCloudDocumentaiV1OcrConfigPremiumFeatures');
