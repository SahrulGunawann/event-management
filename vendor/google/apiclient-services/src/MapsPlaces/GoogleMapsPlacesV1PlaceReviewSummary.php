<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1PlaceReviewSummary extends \Google\Model
{
  protected $disclosureTextType = GoogleTypeLocalizedText::class;
  protected $disclosureTextDataType = '';
  
  public $flagContentUri;
  
  public $reviewsUri;
  protected $textType = GoogleTypeLocalizedText::class;
  protected $textDataType = '';

  
  public function setDisclosureText(GoogleTypeLocalizedText $disclosureText)
  {
    $this->disclosureText = $disclosureText;
  }
  
  public function getDisclosureText()
  {
    return $this->disclosureText;
  }
  
  public function setFlagContentUri($flagContentUri)
  {
    $this->flagContentUri = $flagContentUri;
  }
  
  public function getFlagContentUri()
  {
    return $this->flagContentUri;
  }
  
  public function setReviewsUri($reviewsUri)
  {
    $this->reviewsUri = $reviewsUri;
  }
  
  public function getReviewsUri()
  {
    return $this->reviewsUri;
  }
  
  public function setText(GoogleTypeLocalizedText $text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleMapsPlacesV1PlaceReviewSummary::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1PlaceReviewSummary');
