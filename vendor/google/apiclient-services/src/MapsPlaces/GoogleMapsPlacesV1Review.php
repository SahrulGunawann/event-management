<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1Review extends \Google\Model
{
  protected $authorAttributionType = GoogleMapsPlacesV1AuthorAttribution::class;
  protected $authorAttributionDataType = '';
  
  public $flagContentUri;
  
  public $googleMapsUri;
  
  public $name;
  protected $originalTextType = GoogleTypeLocalizedText::class;
  protected $originalTextDataType = '';
  
  public $publishTime;
  
  public $rating;
  
  public $relativePublishTimeDescription;
  protected $textType = GoogleTypeLocalizedText::class;
  protected $textDataType = '';
  protected $visitDateType = GoogleTypeDate::class;
  protected $visitDateDataType = '';

  
  public function setAuthorAttribution(GoogleMapsPlacesV1AuthorAttribution $authorAttribution)
  {
    $this->authorAttribution = $authorAttribution;
  }
  
  public function getAuthorAttribution()
  {
    return $this->authorAttribution;
  }
  
  public function setFlagContentUri($flagContentUri)
  {
    $this->flagContentUri = $flagContentUri;
  }
  
  public function getFlagContentUri()
  {
    return $this->flagContentUri;
  }
  
  public function setGoogleMapsUri($googleMapsUri)
  {
    $this->googleMapsUri = $googleMapsUri;
  }
  
  public function getGoogleMapsUri()
  {
    return $this->googleMapsUri;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOriginalText(GoogleTypeLocalizedText $originalText)
  {
    $this->originalText = $originalText;
  }
  
  public function getOriginalText()
  {
    return $this->originalText;
  }
  
  public function setPublishTime($publishTime)
  {
    $this->publishTime = $publishTime;
  }
  
  public function getPublishTime()
  {
    return $this->publishTime;
  }
  public function setRating($rating)
  {
    $this->rating = $rating;
  }
  public function getRating()
  {
    return $this->rating;
  }
  
  public function setRelativePublishTimeDescription($relativePublishTimeDescription)
  {
    $this->relativePublishTimeDescription = $relativePublishTimeDescription;
  }
  
  public function getRelativePublishTimeDescription()
  {
    return $this->relativePublishTimeDescription;
  }
  
  public function setText(GoogleTypeLocalizedText $text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setVisitDate(GoogleTypeDate $visitDate)
  {
    $this->visitDate = $visitDate;
  }
  
  public function getVisitDate()
  {
    return $this->visitDate;
  }
}


class_alias(GoogleMapsPlacesV1Review::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1Review');
