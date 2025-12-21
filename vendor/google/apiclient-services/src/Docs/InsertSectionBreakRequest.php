<?php


namespace Google\Service\Docs;

class InsertSectionBreakRequest extends \Google\Model
{
  
  public const SECTION_TYPE_SECTION_TYPE_UNSPECIFIED = 'SECTION_TYPE_UNSPECIFIED';
  
  public const SECTION_TYPE_CONTINUOUS = 'CONTINUOUS';
  
  public const SECTION_TYPE_NEXT_PAGE = 'NEXT_PAGE';
  protected $endOfSegmentLocationType = EndOfSegmentLocation::class;
  protected $endOfSegmentLocationDataType = '';
  protected $locationType = Location::class;
  protected $locationDataType = '';
  
  public $sectionType;

  
  public function setEndOfSegmentLocation(EndOfSegmentLocation $endOfSegmentLocation)
  {
    $this->endOfSegmentLocation = $endOfSegmentLocation;
  }
  
  public function getEndOfSegmentLocation()
  {
    return $this->endOfSegmentLocation;
  }
  
  public function setLocation(Location $location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setSectionType($sectionType)
  {
    $this->sectionType = $sectionType;
  }
  
  public function getSectionType()
  {
    return $this->sectionType;
  }
}


class_alias(InsertSectionBreakRequest::class, 'Google_Service_Docs_InsertSectionBreakRequest');
