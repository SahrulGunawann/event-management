<?php


namespace Google\Service\AnalyticsReporting;

class DynamicSegment extends \Google\Model
{
  
  public $name;
  protected $sessionSegmentType = SegmentDefinition::class;
  protected $sessionSegmentDataType = '';
  protected $userSegmentType = SegmentDefinition::class;
  protected $userSegmentDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSessionSegment(SegmentDefinition $sessionSegment)
  {
    $this->sessionSegment = $sessionSegment;
  }
  
  public function getSessionSegment()
  {
    return $this->sessionSegment;
  }
  
  public function setUserSegment(SegmentDefinition $userSegment)
  {
    $this->userSegment = $userSegment;
  }
  
  public function getUserSegment()
  {
    return $this->userSegment;
  }
}


class_alias(DynamicSegment::class, 'Google_Service_AnalyticsReporting_DynamicSegment');
