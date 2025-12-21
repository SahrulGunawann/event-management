<?php


namespace Google\Service\Docs;

class InsertTextRequest extends \Google\Model
{
  protected $endOfSegmentLocationType = EndOfSegmentLocation::class;
  protected $endOfSegmentLocationDataType = '';
  protected $locationType = Location::class;
  protected $locationDataType = '';
  
  public $text;

  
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
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(InsertTextRequest::class, 'Google_Service_Docs_InsertTextRequest');
