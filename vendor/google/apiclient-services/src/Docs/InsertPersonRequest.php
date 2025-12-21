<?php


namespace Google\Service\Docs;

class InsertPersonRequest extends \Google\Model
{
  protected $endOfSegmentLocationType = EndOfSegmentLocation::class;
  protected $endOfSegmentLocationDataType = '';
  protected $locationType = Location::class;
  protected $locationDataType = '';
  protected $personPropertiesType = PersonProperties::class;
  protected $personPropertiesDataType = '';

  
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
  
  public function setPersonProperties(PersonProperties $personProperties)
  {
    $this->personProperties = $personProperties;
  }
  
  public function getPersonProperties()
  {
    return $this->personProperties;
  }
}


class_alias(InsertPersonRequest::class, 'Google_Service_Docs_InsertPersonRequest');
