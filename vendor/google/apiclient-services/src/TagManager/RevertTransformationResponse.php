<?php


namespace Google\Service\TagManager;

class RevertTransformationResponse extends \Google\Model
{
  protected $transformationType = Transformation::class;
  protected $transformationDataType = '';

  
  public function setTransformation(Transformation $transformation)
  {
    $this->transformation = $transformation;
  }
  
  public function getTransformation()
  {
    return $this->transformation;
  }
}


class_alias(RevertTransformationResponse::class, 'Google_Service_TagManager_RevertTransformationResponse');
