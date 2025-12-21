<?php


namespace Google\Service\Dfareporting;

class CreativeAssignment extends \Google\Collection
{
  protected $collection_key = 'richMediaExitOverrides';
  
  public $active;
  
  public $applyEventTags;
  protected $clickThroughUrlType = ClickThroughUrl::class;
  protected $clickThroughUrlDataType = '';
  protected $companionCreativeOverridesType = CompanionClickThroughOverride::class;
  protected $companionCreativeOverridesDataType = 'array';
  protected $creativeGroupAssignmentsType = CreativeGroupAssignment::class;
  protected $creativeGroupAssignmentsDataType = 'array';
  
  public $creativeId;
  protected $creativeIdDimensionValueType = DimensionValue::class;
  protected $creativeIdDimensionValueDataType = '';
  
  public $endTime;
  protected $richMediaExitOverridesType = RichMediaExitOverride::class;
  protected $richMediaExitOverridesDataType = 'array';
  
  public $sequence;
  
  public $sslCompliant;
  
  public $startTime;
  
  public $weight;

  
  public function setActive($active)
  {
    $this->active = $active;
  }
  
  public function getActive()
  {
    return $this->active;
  }
  
  public function setApplyEventTags($applyEventTags)
  {
    $this->applyEventTags = $applyEventTags;
  }
  
  public function getApplyEventTags()
  {
    return $this->applyEventTags;
  }
  
  public function setClickThroughUrl(ClickThroughUrl $clickThroughUrl)
  {
    $this->clickThroughUrl = $clickThroughUrl;
  }
  
  public function getClickThroughUrl()
  {
    return $this->clickThroughUrl;
  }
  
  public function setCompanionCreativeOverrides($companionCreativeOverrides)
  {
    $this->companionCreativeOverrides = $companionCreativeOverrides;
  }
  
  public function getCompanionCreativeOverrides()
  {
    return $this->companionCreativeOverrides;
  }
  
  public function setCreativeGroupAssignments($creativeGroupAssignments)
  {
    $this->creativeGroupAssignments = $creativeGroupAssignments;
  }
  
  public function getCreativeGroupAssignments()
  {
    return $this->creativeGroupAssignments;
  }
  
  public function setCreativeId($creativeId)
  {
    $this->creativeId = $creativeId;
  }
  
  public function getCreativeId()
  {
    return $this->creativeId;
  }
  
  public function setCreativeIdDimensionValue(DimensionValue $creativeIdDimensionValue)
  {
    $this->creativeIdDimensionValue = $creativeIdDimensionValue;
  }
  
  public function getCreativeIdDimensionValue()
  {
    return $this->creativeIdDimensionValue;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setRichMediaExitOverrides($richMediaExitOverrides)
  {
    $this->richMediaExitOverrides = $richMediaExitOverrides;
  }
  
  public function getRichMediaExitOverrides()
  {
    return $this->richMediaExitOverrides;
  }
  
  public function setSequence($sequence)
  {
    $this->sequence = $sequence;
  }
  
  public function getSequence()
  {
    return $this->sequence;
  }
  
  public function setSslCompliant($sslCompliant)
  {
    $this->sslCompliant = $sslCompliant;
  }
  
  public function getSslCompliant()
  {
    return $this->sslCompliant;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setWeight($weight)
  {
    $this->weight = $weight;
  }
  
  public function getWeight()
  {
    return $this->weight;
  }
}


class_alias(CreativeAssignment::class, 'Google_Service_Dfareporting_CreativeAssignment');
