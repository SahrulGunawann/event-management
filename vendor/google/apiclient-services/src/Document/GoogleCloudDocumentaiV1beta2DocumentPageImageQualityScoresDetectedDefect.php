<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta2DocumentPageImageQualityScoresDetectedDefect extends \Google\Model
{
  
  public $confidence;
  
  public $type;

  
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  
  public function getConfidence()
  {
    return $this->confidence;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudDocumentaiV1beta2DocumentPageImageQualityScoresDetectedDefect::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta2DocumentPageImageQualityScoresDetectedDefect');
