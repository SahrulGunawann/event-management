<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1ContextualContentJustificationReviewJustification extends \Google\Model
{
  protected $highlightedTextType = GoogleMapsPlacesV1ContextualContentJustificationReviewJustificationHighlightedText::class;
  protected $highlightedTextDataType = '';
  protected $reviewType = GoogleMapsPlacesV1Review::class;
  protected $reviewDataType = '';

  
  public function setHighlightedText(GoogleMapsPlacesV1ContextualContentJustificationReviewJustificationHighlightedText $highlightedText)
  {
    $this->highlightedText = $highlightedText;
  }
  
  public function getHighlightedText()
  {
    return $this->highlightedText;
  }
  
  public function setReview(GoogleMapsPlacesV1Review $review)
  {
    $this->review = $review;
  }
  
  public function getReview()
  {
    return $this->review;
  }
}


class_alias(GoogleMapsPlacesV1ContextualContentJustificationReviewJustification::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1ContextualContentJustificationReviewJustification');
