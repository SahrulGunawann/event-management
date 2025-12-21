<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1ContextualContentJustification extends \Google\Model
{
  protected $businessAvailabilityAttributesJustificationType = GoogleMapsPlacesV1ContextualContentJustificationBusinessAvailabilityAttributesJustification::class;
  protected $businessAvailabilityAttributesJustificationDataType = '';
  protected $reviewJustificationType = GoogleMapsPlacesV1ContextualContentJustificationReviewJustification::class;
  protected $reviewJustificationDataType = '';

  
  public function setBusinessAvailabilityAttributesJustification(GoogleMapsPlacesV1ContextualContentJustificationBusinessAvailabilityAttributesJustification $businessAvailabilityAttributesJustification)
  {
    $this->businessAvailabilityAttributesJustification = $businessAvailabilityAttributesJustification;
  }
  
  public function getBusinessAvailabilityAttributesJustification()
  {
    return $this->businessAvailabilityAttributesJustification;
  }
  
  public function setReviewJustification(GoogleMapsPlacesV1ContextualContentJustificationReviewJustification $reviewJustification)
  {
    $this->reviewJustification = $reviewJustification;
  }
  
  public function getReviewJustification()
  {
    return $this->reviewJustification;
  }
}


class_alias(GoogleMapsPlacesV1ContextualContentJustification::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1ContextualContentJustification');
