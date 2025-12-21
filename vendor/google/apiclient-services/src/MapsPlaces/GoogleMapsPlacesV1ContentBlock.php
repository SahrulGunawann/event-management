<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1ContentBlock extends \Google\Collection
{
  protected $collection_key = 'referencedPlaces';
  protected $contentType = GoogleTypeLocalizedText::class;
  protected $contentDataType = '';
  
  public $referencedPlaces;

  
  public function setContent(GoogleTypeLocalizedText $content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setReferencedPlaces($referencedPlaces)
  {
    $this->referencedPlaces = $referencedPlaces;
  }
  
  public function getReferencedPlaces()
  {
    return $this->referencedPlaces;
  }
}


class_alias(GoogleMapsPlacesV1ContentBlock::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1ContentBlock');
