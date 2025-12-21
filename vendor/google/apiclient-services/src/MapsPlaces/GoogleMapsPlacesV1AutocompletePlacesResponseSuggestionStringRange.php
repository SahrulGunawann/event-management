<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1AutocompletePlacesResponseSuggestionStringRange extends \Google\Model
{
  
  public $endOffset;
  
  public $startOffset;

  
  public function setEndOffset($endOffset)
  {
    $this->endOffset = $endOffset;
  }
  
  public function getEndOffset()
  {
    return $this->endOffset;
  }
  
  public function setStartOffset($startOffset)
  {
    $this->startOffset = $startOffset;
  }
  
  public function getStartOffset()
  {
    return $this->startOffset;
  }
}


class_alias(GoogleMapsPlacesV1AutocompletePlacesResponseSuggestionStringRange::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1AutocompletePlacesResponseSuggestionStringRange');
