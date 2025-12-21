<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaVideoObjectTrackingAnnotation extends \Google\Model
{
  
  public $annotationSpecId;
  
  public $displayName;
  
  public $instanceId;
  
  public $timeOffset;
  
  public $xMax;
  
  public $xMin;
  
  public $yMax;
  
  public $yMin;

  
  public function setAnnotationSpecId($annotationSpecId)
  {
    $this->annotationSpecId = $annotationSpecId;
  }
  
  public function getAnnotationSpecId()
  {
    return $this->annotationSpecId;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setInstanceId($instanceId)
  {
    $this->instanceId = $instanceId;
  }
  
  public function getInstanceId()
  {
    return $this->instanceId;
  }
  
  public function setTimeOffset($timeOffset)
  {
    $this->timeOffset = $timeOffset;
  }
  
  public function getTimeOffset()
  {
    return $this->timeOffset;
  }
  public function setXMax($xMax)
  {
    $this->xMax = $xMax;
  }
  public function getXMax()
  {
    return $this->xMax;
  }
  public function setXMin($xMin)
  {
    $this->xMin = $xMin;
  }
  public function getXMin()
  {
    return $this->xMin;
  }
  public function setYMax($yMax)
  {
    $this->yMax = $yMax;
  }
  public function getYMax()
  {
    return $this->yMax;
  }
  public function setYMin($yMin)
  {
    $this->yMin = $yMin;
  }
  public function getYMin()
  {
    return $this->yMin;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaVideoObjectTrackingAnnotation::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaVideoObjectTrackingAnnotation');
