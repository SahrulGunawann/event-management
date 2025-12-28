<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1ProcessOptionsLayoutConfig extends \Google\Model
{
  protected $chunkingConfigType = GoogleCloudDocumentaiV1ProcessOptionsLayoutConfigChunkingConfig::class;
  protected $chunkingConfigDataType = '';
  
  public $enableImageAnnotation;
  
  public $enableTableAnnotation;
  
  public $returnBoundingBoxes;
  
  public $returnImages;

  
  public function setChunkingConfig(GoogleCloudDocumentaiV1ProcessOptionsLayoutConfigChunkingConfig $chunkingConfig)
  {
    $this->chunkingConfig = $chunkingConfig;
  }
  
  public function getChunkingConfig()
  {
    return $this->chunkingConfig;
  }
  
  public function setEnableImageAnnotation($enableImageAnnotation)
  {
    $this->enableImageAnnotation = $enableImageAnnotation;
  }
  
  public function getEnableImageAnnotation()
  {
    return $this->enableImageAnnotation;
  }
  
  public function setEnableTableAnnotation($enableTableAnnotation)
  {
    $this->enableTableAnnotation = $enableTableAnnotation;
  }
  
  public function getEnableTableAnnotation()
  {
    return $this->enableTableAnnotation;
  }
  
  public function setReturnBoundingBoxes($returnBoundingBoxes)
  {
    $this->returnBoundingBoxes = $returnBoundingBoxes;
  }
  
  public function getReturnBoundingBoxes()
  {
    return $this->returnBoundingBoxes;
  }
  
  public function setReturnImages($returnImages)
  {
    $this->returnImages = $returnImages;
  }
  
  public function getReturnImages()
  {
    return $this->returnImages;
  }
}


class_alias(GoogleCloudDocumentaiV1ProcessOptionsLayoutConfig::class, 'Google_Service_Document_GoogleCloudDocumentaiV1ProcessOptionsLayoutConfig');
