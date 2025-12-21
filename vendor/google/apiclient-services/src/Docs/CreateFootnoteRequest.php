<?php


namespace Google\Service\Docs;

class CreateFootnoteRequest extends \Google\Model
{
  protected $endOfSegmentLocationType = EndOfSegmentLocation::class;
  protected $endOfSegmentLocationDataType = '';
  protected $locationType = Location::class;
  protected $locationDataType = '';

  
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
}


class_alias(CreateFootnoteRequest::class, 'Google_Service_Docs_CreateFootnoteRequest');
