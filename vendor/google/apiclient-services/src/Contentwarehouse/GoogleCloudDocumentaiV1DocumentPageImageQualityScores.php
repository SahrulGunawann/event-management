<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudDocumentaiV1DocumentPageImageQualityScores extends \Google\Collection
{
  protected $collection_key = 'detectedDefects';
  protected $detectedDefectsType = GoogleCloudDocumentaiV1DocumentPageImageQualityScoresDetectedDefect::class;
  protected $detectedDefectsDataType = 'array';
  
  public $qualityScore;

  
  public function setDetectedDefects($detectedDefects)
  {
    $this->detectedDefects = $detectedDefects;
  }
  
  public function getDetectedDefects()
  {
    return $this->detectedDefects;
  }
  
  public function setQualityScore($qualityScore)
  {
    $this->qualityScore = $qualityScore;
  }
  
  public function getQualityScore()
  {
    return $this->qualityScore;
  }
}


class_alias(GoogleCloudDocumentaiV1DocumentPageImageQualityScores::class, 'Google_Service_Contentwarehouse_GoogleCloudDocumentaiV1DocumentPageImageQualityScores');
