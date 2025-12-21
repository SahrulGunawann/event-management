<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1OcrConfig extends \Google\Collection
{
  protected $collection_key = 'advancedOcrOptions';
  
  public $advancedOcrOptions;
  
  public $computeStyleInfo;
  
  public $disableCharacterBoxesDetection;
  
  public $enableImageQualityScores;
  
  public $enableNativePdfParsing;
  
  public $enableSymbol;
  protected $hintsType = GoogleCloudDocumentaiV1OcrConfigHints::class;
  protected $hintsDataType = '';
  protected $premiumFeaturesType = GoogleCloudDocumentaiV1OcrConfigPremiumFeatures::class;
  protected $premiumFeaturesDataType = '';

  
  public function setAdvancedOcrOptions($advancedOcrOptions)
  {
    $this->advancedOcrOptions = $advancedOcrOptions;
  }
  
  public function getAdvancedOcrOptions()
  {
    return $this->advancedOcrOptions;
  }
  
  public function setComputeStyleInfo($computeStyleInfo)
  {
    $this->computeStyleInfo = $computeStyleInfo;
  }
  
  public function getComputeStyleInfo()
  {
    return $this->computeStyleInfo;
  }
  
  public function setDisableCharacterBoxesDetection($disableCharacterBoxesDetection)
  {
    $this->disableCharacterBoxesDetection = $disableCharacterBoxesDetection;
  }
  
  public function getDisableCharacterBoxesDetection()
  {
    return $this->disableCharacterBoxesDetection;
  }
  
  public function setEnableImageQualityScores($enableImageQualityScores)
  {
    $this->enableImageQualityScores = $enableImageQualityScores;
  }
  
  public function getEnableImageQualityScores()
  {
    return $this->enableImageQualityScores;
  }
  
  public function setEnableNativePdfParsing($enableNativePdfParsing)
  {
    $this->enableNativePdfParsing = $enableNativePdfParsing;
  }
  
  public function getEnableNativePdfParsing()
  {
    return $this->enableNativePdfParsing;
  }
  
  public function setEnableSymbol($enableSymbol)
  {
    $this->enableSymbol = $enableSymbol;
  }
  
  public function getEnableSymbol()
  {
    return $this->enableSymbol;
  }
  
  public function setHints(GoogleCloudDocumentaiV1OcrConfigHints $hints)
  {
    $this->hints = $hints;
  }
  
  public function getHints()
  {
    return $this->hints;
  }
  
  public function setPremiumFeatures(GoogleCloudDocumentaiV1OcrConfigPremiumFeatures $premiumFeatures)
  {
    $this->premiumFeatures = $premiumFeatures;
  }
  
  public function getPremiumFeatures()
  {
    return $this->premiumFeatures;
  }
}


class_alias(GoogleCloudDocumentaiV1OcrConfig::class, 'Google_Service_Document_GoogleCloudDocumentaiV1OcrConfig');
