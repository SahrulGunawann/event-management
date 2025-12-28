<?php


namespace Google\Service\Docs;

class InsertDateRequest extends \Google\Model
{
  protected $dateElementPropertiesType = DateElementProperties::class;
  protected $dateElementPropertiesDataType = '';
  protected $endOfSegmentLocationType = EndOfSegmentLocation::class;
  protected $endOfSegmentLocationDataType = '';
  protected $locationType = Location::class;
  protected $locationDataType = '';

  
  public function setDateElementProperties(DateElementProperties $dateElementProperties)
  {
    $this->dateElementProperties = $dateElementProperties;
  }
  
  public function getDateElementProperties()
  {
    return $this->dateElementProperties;
  }
  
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


class_alias(InsertDateRequest::class, 'Google_Service_Docs_InsertDateRequest');
