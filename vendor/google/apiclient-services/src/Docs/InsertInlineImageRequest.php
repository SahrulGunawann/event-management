<?php


namespace Google\Service\Docs;

class InsertInlineImageRequest extends \Google\Model
{
  protected $endOfSegmentLocationType = EndOfSegmentLocation::class;
  protected $endOfSegmentLocationDataType = '';
  protected $locationType = Location::class;
  protected $locationDataType = '';
  protected $objectSizeType = Size::class;
  protected $objectSizeDataType = '';
  
  public $uri;

  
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
  
  public function setObjectSize(Size $objectSize)
  {
    $this->objectSize = $objectSize;
  }
  
  public function getObjectSize()
  {
    return $this->objectSize;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(InsertInlineImageRequest::class, 'Google_Service_Docs_InsertInlineImageRequest');
