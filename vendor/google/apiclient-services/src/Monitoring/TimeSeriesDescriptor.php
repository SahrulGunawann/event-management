<?php


namespace Google\Service\Monitoring;

class TimeSeriesDescriptor extends \Google\Collection
{
  protected $collection_key = 'pointDescriptors';
  protected $labelDescriptorsType = LabelDescriptor::class;
  protected $labelDescriptorsDataType = 'array';
  protected $pointDescriptorsType = ValueDescriptor::class;
  protected $pointDescriptorsDataType = 'array';

  
  public function setLabelDescriptors($labelDescriptors)
  {
    $this->labelDescriptors = $labelDescriptors;
  }
  
  public function getLabelDescriptors()
  {
    return $this->labelDescriptors;
  }
  
  public function setPointDescriptors($pointDescriptors)
  {
    $this->pointDescriptors = $pointDescriptors;
  }
  
  public function getPointDescriptors()
  {
    return $this->pointDescriptors;
  }
}


class_alias(TimeSeriesDescriptor::class, 'Google_Service_Monitoring_TimeSeriesDescriptor');
