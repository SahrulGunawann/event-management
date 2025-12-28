<?php


namespace Google\Service\Slides;

class UpdatePageElementTransformRequest extends \Google\Model
{
  
  public const APPLY_MODE_APPLY_MODE_UNSPECIFIED = 'APPLY_MODE_UNSPECIFIED';
  
  public const APPLY_MODE_RELATIVE = 'RELATIVE';
  
  public const APPLY_MODE_ABSOLUTE = 'ABSOLUTE';
  
  public $applyMode;
  
  public $objectId;
  protected $transformType = AffineTransform::class;
  protected $transformDataType = '';

  
  public function setApplyMode($applyMode)
  {
    $this->applyMode = $applyMode;
  }
  
  public function getApplyMode()
  {
    return $this->applyMode;
  }
  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
  
  public function setTransform(AffineTransform $transform)
  {
    $this->transform = $transform;
  }
  
  public function getTransform()
  {
    return $this->transform;
  }
}


class_alias(UpdatePageElementTransformRequest::class, 'Google_Service_Slides_UpdatePageElementTransformRequest');
