<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1AutocompletePlacesResponseSuggestion extends \Google\Model
{
  protected $placePredictionType = GoogleMapsPlacesV1AutocompletePlacesResponseSuggestionPlacePrediction::class;
  protected $placePredictionDataType = '';
  protected $queryPredictionType = GoogleMapsPlacesV1AutocompletePlacesResponseSuggestionQueryPrediction::class;
  protected $queryPredictionDataType = '';

  
  public function setPlacePrediction(GoogleMapsPlacesV1AutocompletePlacesResponseSuggestionPlacePrediction $placePrediction)
  {
    $this->placePrediction = $placePrediction;
  }
  
  public function getPlacePrediction()
  {
    return $this->placePrediction;
  }
  
  public function setQueryPrediction(GoogleMapsPlacesV1AutocompletePlacesResponseSuggestionQueryPrediction $queryPrediction)
  {
    $this->queryPrediction = $queryPrediction;
  }
  
  public function getQueryPrediction()
  {
    return $this->queryPrediction;
  }
}


class_alias(GoogleMapsPlacesV1AutocompletePlacesResponseSuggestion::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1AutocompletePlacesResponseSuggestion');
