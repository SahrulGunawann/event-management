<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GroundingChunkMapsPlaceAnswerSourcesReviewSnippet extends \Google\Model
{
  
  public $googleMapsUri;
  
  public $reviewId;
  
  public $title;

  
  public function setGoogleMapsUri($googleMapsUri)
  {
    $this->googleMapsUri = $googleMapsUri;
  }
  
  public function getGoogleMapsUri()
  {
    return $this->googleMapsUri;
  }
  
  public function setReviewId($reviewId)
  {
    $this->reviewId = $reviewId;
  }
  
  public function getReviewId()
  {
    return $this->reviewId;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(GoogleCloudAiplatformV1GroundingChunkMapsPlaceAnswerSourcesReviewSnippet::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GroundingChunkMapsPlaceAnswerSourcesReviewSnippet');
