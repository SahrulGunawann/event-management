<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1AutocompletePlacesResponse extends \Google\Collection
{
  protected $collection_key = 'suggestions';
  protected $suggestionsType = GoogleMapsPlacesV1AutocompletePlacesResponseSuggestion::class;
  protected $suggestionsDataType = 'array';

  
  public function setSuggestions($suggestions)
  {
    $this->suggestions = $suggestions;
  }
  
  public function getSuggestions()
  {
    return $this->suggestions;
  }
}


class_alias(GoogleMapsPlacesV1AutocompletePlacesResponse::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1AutocompletePlacesResponse');
