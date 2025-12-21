<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentMessageRbmStandaloneCard extends \Google\Model
{
  
  public const CARD_ORIENTATION_CARD_ORIENTATION_UNSPECIFIED = 'CARD_ORIENTATION_UNSPECIFIED';
  
  public const CARD_ORIENTATION_HORIZONTAL = 'HORIZONTAL';
  
  public const CARD_ORIENTATION_VERTICAL = 'VERTICAL';
  
  public const THUMBNAIL_IMAGE_ALIGNMENT_THUMBNAIL_IMAGE_ALIGNMENT_UNSPECIFIED = 'THUMBNAIL_IMAGE_ALIGNMENT_UNSPECIFIED';
  
  public const THUMBNAIL_IMAGE_ALIGNMENT_LEFT = 'LEFT';
  
  public const THUMBNAIL_IMAGE_ALIGNMENT_RIGHT = 'RIGHT';
  protected $cardContentType = GoogleCloudDialogflowV2beta1IntentMessageRbmCardContent::class;
  protected $cardContentDataType = '';
  
  public $cardOrientation;
  
  public $thumbnailImageAlignment;

  
  public function setCardContent(GoogleCloudDialogflowV2beta1IntentMessageRbmCardContent $cardContent)
  {
    $this->cardContent = $cardContent;
  }
  
  public function getCardContent()
  {
    return $this->cardContent;
  }
  
  public function setCardOrientation($cardOrientation)
  {
    $this->cardOrientation = $cardOrientation;
  }
  
  public function getCardOrientation()
  {
    return $this->cardOrientation;
  }
  
  public function setThumbnailImageAlignment($thumbnailImageAlignment)
  {
    $this->thumbnailImageAlignment = $thumbnailImageAlignment;
  }
  
  public function getThumbnailImageAlignment()
  {
    return $this->thumbnailImageAlignment;
  }
}


class_alias(GoogleCloudDialogflowV2beta1IntentMessageRbmStandaloneCard::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentMessageRbmStandaloneCard');
