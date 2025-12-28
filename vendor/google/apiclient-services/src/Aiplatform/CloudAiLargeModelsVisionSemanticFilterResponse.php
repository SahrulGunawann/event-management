<?php


namespace Google\Service\Aiplatform;

class CloudAiLargeModelsVisionSemanticFilterResponse extends \Google\Collection
{
  protected $collection_key = 'namedBoundingBoxes';
  protected $namedBoundingBoxesType = CloudAiLargeModelsVisionNamedBoundingBox::class;
  protected $namedBoundingBoxesDataType = 'array';
  
  public $passedSemanticFilter;

  
  public function setNamedBoundingBoxes($namedBoundingBoxes)
  {
    $this->namedBoundingBoxes = $namedBoundingBoxes;
  }
  
  public function getNamedBoundingBoxes()
  {
    return $this->namedBoundingBoxes;
  }
  
  public function setPassedSemanticFilter($passedSemanticFilter)
  {
    $this->passedSemanticFilter = $passedSemanticFilter;
  }
  
  public function getPassedSemanticFilter()
  {
    return $this->passedSemanticFilter;
  }
}


class_alias(CloudAiLargeModelsVisionSemanticFilterResponse::class, 'Google_Service_Aiplatform_CloudAiLargeModelsVisionSemanticFilterResponse');
