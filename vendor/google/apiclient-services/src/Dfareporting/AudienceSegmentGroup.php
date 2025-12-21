<?php


namespace Google\Service\Dfareporting;

class AudienceSegmentGroup extends \Google\Collection
{
  protected $collection_key = 'audienceSegments';
  protected $audienceSegmentsType = AudienceSegment::class;
  protected $audienceSegmentsDataType = 'array';
  
  public $id;
  
  public $name;

  
  public function setAudienceSegments($audienceSegments)
  {
    $this->audienceSegments = $audienceSegments;
  }
  
  public function getAudienceSegments()
  {
    return $this->audienceSegments;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(AudienceSegmentGroup::class, 'Google_Service_Dfareporting_AudienceSegmentGroup');
