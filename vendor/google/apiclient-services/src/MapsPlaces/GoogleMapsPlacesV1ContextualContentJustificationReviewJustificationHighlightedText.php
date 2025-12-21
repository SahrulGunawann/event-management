<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1ContextualContentJustificationReviewJustificationHighlightedText extends \Google\Collection
{
  protected $collection_key = 'highlightedTextRanges';
  protected $highlightedTextRangesType = GoogleMapsPlacesV1ContextualContentJustificationReviewJustificationHighlightedTextHighlightedTextRange::class;
  protected $highlightedTextRangesDataType = 'array';
  
  public $text;

  
  public function setHighlightedTextRanges($highlightedTextRanges)
  {
    $this->highlightedTextRanges = $highlightedTextRanges;
  }
  
  public function getHighlightedTextRanges()
  {
    return $this->highlightedTextRanges;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleMapsPlacesV1ContextualContentJustificationReviewJustificationHighlightedText::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1ContextualContentJustificationReviewJustificationHighlightedText');
