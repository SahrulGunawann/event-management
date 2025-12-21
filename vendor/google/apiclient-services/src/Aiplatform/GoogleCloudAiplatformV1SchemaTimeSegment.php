<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTimeSegment extends \Google\Model
{
  
  public $endTimeOffset;
  
  public $startTimeOffset;

  
  public function setEndTimeOffset($endTimeOffset)
  {
    $this->endTimeOffset = $endTimeOffset;
  }
  
  public function getEndTimeOffset()
  {
    return $this->endTimeOffset;
  }
  
  public function setStartTimeOffset($startTimeOffset)
  {
    $this->startTimeOffset = $startTimeOffset;
  }
  
  public function getStartTimeOffset()
  {
    return $this->startTimeOffset;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaTimeSegment::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTimeSegment');
