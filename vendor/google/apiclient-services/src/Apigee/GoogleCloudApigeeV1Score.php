<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1Score extends \Google\Collection
{
  protected $collection_key = 'subcomponents';
  protected $componentType = GoogleCloudApigeeV1ScoreComponent::class;
  protected $componentDataType = '';
  protected $subcomponentsType = GoogleCloudApigeeV1ScoreComponent::class;
  protected $subcomponentsDataType = 'array';
  protected $timeRangeType = GoogleTypeInterval::class;
  protected $timeRangeDataType = '';

  
  public function setComponent(GoogleCloudApigeeV1ScoreComponent $component)
  {
    $this->component = $component;
  }
  
  public function getComponent()
  {
    return $this->component;
  }
  
  public function setSubcomponents($subcomponents)
  {
    $this->subcomponents = $subcomponents;
  }
  
  public function getSubcomponents()
  {
    return $this->subcomponents;
  }
  
  public function setTimeRange(GoogleTypeInterval $timeRange)
  {
    $this->timeRange = $timeRange;
  }
  
  public function getTimeRange()
  {
    return $this->timeRange;
  }
}


class_alias(GoogleCloudApigeeV1Score::class, 'Google_Service_Apigee_GoogleCloudApigeeV1Score');
