<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1VideoThumbnail extends \Google\Model
{
  
  public $thumbnail;
  
  public $timeOffset;

  
  public function setThumbnail($thumbnail)
  {
    $this->thumbnail = $thumbnail;
  }
  
  public function getThumbnail()
  {
    return $this->thumbnail;
  }
  
  public function setTimeOffset($timeOffset)
  {
    $this->timeOffset = $timeOffset;
  }
  
  public function getTimeOffset()
  {
    return $this->timeOffset;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1VideoThumbnail::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1VideoThumbnail');
