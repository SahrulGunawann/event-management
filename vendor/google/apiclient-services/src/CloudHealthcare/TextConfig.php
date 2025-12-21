<?php


namespace Google\Service\CloudHealthcare;

class TextConfig extends \Google\Collection
{
  protected $collection_key = 'transformations';
  protected $additionalTransformationsType = InfoTypeTransformation::class;
  protected $additionalTransformationsDataType = 'array';
  
  public $excludeInfoTypes;
  protected $transformationsType = InfoTypeTransformation::class;
  protected $transformationsDataType = 'array';

  
  public function setAdditionalTransformations($additionalTransformations)
  {
    $this->additionalTransformations = $additionalTransformations;
  }
  
  public function getAdditionalTransformations()
  {
    return $this->additionalTransformations;
  }
  
  public function setExcludeInfoTypes($excludeInfoTypes)
  {
    $this->excludeInfoTypes = $excludeInfoTypes;
  }
  
  public function getExcludeInfoTypes()
  {
    return $this->excludeInfoTypes;
  }
  
  public function setTransformations($transformations)
  {
    $this->transformations = $transformations;
  }
  
  public function getTransformations()
  {
    return $this->transformations;
  }
}


class_alias(TextConfig::class, 'Google_Service_CloudHealthcare_TextConfig');
