<?php


namespace Google\Service\AnalyticsData;

class SamplingMetadata extends \Google\Model
{
  
  public $samplesReadCount;
  
  public $samplingSpaceSize;

  
  public function setSamplesReadCount($samplesReadCount)
  {
    $this->samplesReadCount = $samplesReadCount;
  }
  
  public function getSamplesReadCount()
  {
    return $this->samplesReadCount;
  }
  
  public function setSamplingSpaceSize($samplingSpaceSize)
  {
    $this->samplingSpaceSize = $samplingSpaceSize;
  }
  
  public function getSamplingSpaceSize()
  {
    return $this->samplingSpaceSize;
  }
}


class_alias(SamplingMetadata::class, 'Google_Service_AnalyticsData_SamplingMetadata');
