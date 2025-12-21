<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1AutocompletePlacesResponseSuggestionPlacePrediction extends \Google\Collection
{
  protected $collection_key = 'types';
  
  public $distanceMeters;
  
  public $place;
  
  public $placeId;
  protected $structuredFormatType = GoogleMapsPlacesV1AutocompletePlacesResponseSuggestionStructuredFormat::class;
  protected $structuredFormatDataType = '';
  protected $textType = GoogleMapsPlacesV1AutocompletePlacesResponseSuggestionFormattableText::class;
  protected $textDataType = '';
  
  public $types;

  
  public function setDistanceMeters($distanceMeters)
  {
    $this->distanceMeters = $distanceMeters;
  }
  
  public function getDistanceMeters()
  {
    return $this->distanceMeters;
  }
  
  public function setPlace($place)
  {
    $this->place = $place;
  }
  
  public function getPlace()
  {
    return $this->place;
  }
  
  public function setPlaceId($placeId)
  {
    $this->placeId = $placeId;
  }
  
  public function getPlaceId()
  {
    return $this->placeId;
  }
  
  public function setStructuredFormat(GoogleMapsPlacesV1AutocompletePlacesResponseSuggestionStructuredFormat $structuredFormat)
  {
    $this->structuredFormat = $structuredFormat;
  }
  
  public function getStructuredFormat()
  {
    return $this->structuredFormat;
  }
  
  public function setText(GoogleMapsPlacesV1AutocompletePlacesResponseSuggestionFormattableText $text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setTypes($types)
  {
    $this->types = $types;
  }
  
  public function getTypes()
  {
    return $this->types;
  }
}


class_alias(GoogleMapsPlacesV1AutocompletePlacesResponseSuggestionPlacePrediction::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1AutocompletePlacesResponseSuggestionPlacePrediction');
