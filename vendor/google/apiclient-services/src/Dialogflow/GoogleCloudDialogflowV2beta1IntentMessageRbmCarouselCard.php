<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentMessageRbmCarouselCard extends \Google\Collection
{
  
  public const CARD_WIDTH_CARD_WIDTH_UNSPECIFIED = 'CARD_WIDTH_UNSPECIFIED';
  
  public const CARD_WIDTH_SMALL = 'SMALL';
  
  public const CARD_WIDTH_MEDIUM = 'MEDIUM';
  protected $collection_key = 'cardContents';
  protected $cardContentsType = GoogleCloudDialogflowV2beta1IntentMessageRbmCardContent::class;
  protected $cardContentsDataType = 'array';
  
  public $cardWidth;

  
  public function setCardContents($cardContents)
  {
    $this->cardContents = $cardContents;
  }
  
  public function getCardContents()
  {
    return $this->cardContents;
  }
  
  public function setCardWidth($cardWidth)
  {
    $this->cardWidth = $cardWidth;
  }
  
  public function getCardWidth()
  {
    return $this->cardWidth;
  }
}


class_alias(GoogleCloudDialogflowV2beta1IntentMessageRbmCarouselCard::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentMessageRbmCarouselCard');
