<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1DocumentPageImageQualityScoresDetectedDefect extends \Google\Model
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


class_alias(GoogleCloudDocumentaiV1DocumentPageImageQualityScoresDetectedDefect::class, 'Google_Service_Document_GoogleCloudDocumentaiV1DocumentPageImageQualityScoresDetectedDefect');
