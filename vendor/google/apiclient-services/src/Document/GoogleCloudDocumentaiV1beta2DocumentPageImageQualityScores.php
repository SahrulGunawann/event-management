<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta2DocumentPageImageQualityScores extends \Google\Collection
{
  protected $collection_key = 'detectedDefects';
  protected $detectedDefectsType = GoogleCloudDocumentaiV1beta2DocumentPageImageQualityScoresDetectedDefect::class;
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


class_alias(GoogleCloudDocumentaiV1beta2DocumentPageImageQualityScores::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta2DocumentPageImageQualityScores');
