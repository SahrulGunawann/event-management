<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta2DocumentLabel extends \Google\Model
{
  
  public $automlModel;
  
  public $confidence;
  
  public $name;

  
  public function setAutomlModel($automlModel)
  {
    $this->automlModel = $automlModel;
  }
  
  public function getAutomlModel()
  {
    return $this->automlModel;
  }
  
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  
  public function getConfidence()
  {
    return $this->confidence;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudDocumentaiV1beta2DocumentLabel::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta2DocumentLabel');
