<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPredictPredictionVideoObjectTrackingPredictionResultFrame extends \Google\Model
{
  
  public $timeOffset;
  
  public $xMax;
  
  public $xMin;
  
  public $yMax;
  
  public $yMin;

  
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


class_alias(GoogleCloudAiplatformV1SchemaPredictPredictionVideoObjectTrackingPredictionResultFrame::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPredictPredictionVideoObjectTrackingPredictionResultFrame');
