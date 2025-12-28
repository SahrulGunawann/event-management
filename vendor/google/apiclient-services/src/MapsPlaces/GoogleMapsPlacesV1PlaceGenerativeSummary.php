<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1PlaceGenerativeSummary extends \Google\Model
{
  protected $disclosureTextType = GoogleTypeLocalizedText::class;
  protected $disclosureTextDataType = '';
  protected $overviewType = GoogleTypeLocalizedText::class;
  protected $overviewDataType = '';
  
  public $overviewFlagContentUri;

  
  public function setDisclosureText(GoogleTypeLocalizedText $disclosureText)
  {
    $this->disclosureText = $disclosureText;
  }
  
  public function getDisclosureText()
  {
    return $this->disclosureText;
  }
  
  public function setOverview(GoogleTypeLocalizedText $overview)
  {
    $this->overview = $overview;
  }
  
  public function getOverview()
  {
    return $this->overview;
  }
  
  public function setOverviewFlagContentUri($overviewFlagContentUri)
  {
    $this->overviewFlagContentUri = $overviewFlagContentUri;
  }
  
  public function getOverviewFlagContentUri()
  {
    return $this->overviewFlagContentUri;
  }
}


class_alias(GoogleMapsPlacesV1PlaceGenerativeSummary::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1PlaceGenerativeSummary');
