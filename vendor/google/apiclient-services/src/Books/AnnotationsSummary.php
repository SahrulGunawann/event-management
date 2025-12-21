<?php


namespace Google\Service\Books;

class AnnotationsSummary extends \Google\Collection
{
  protected $collection_key = 'layers';
  
  public $kind;
  protected $layersType = AnnotationsSummaryLayers::class;
  protected $layersDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLayers($layers)
  {
    $this->layers = $layers;
  }
  
  public function getLayers()
  {
    return $this->layers;
  }
}


class_alias(AnnotationsSummary::class, 'Google_Service_Books_AnnotationsSummary');
