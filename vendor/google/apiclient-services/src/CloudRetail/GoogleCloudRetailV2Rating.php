<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2Rating extends \Google\Collection
{
  protected $collection_key = 'ratingHistogram';
  
  public $averageRating;
  
  public $ratingCount;
  
  public $ratingHistogram;

  
  public function setAverageRating($averageRating)
  {
    $this->averageRating = $averageRating;
  }
  
  public function getAverageRating()
  {
    return $this->averageRating;
  }
  
  public function setRatingCount($ratingCount)
  {
    $this->ratingCount = $ratingCount;
  }
  
  public function getRatingCount()
  {
    return $this->ratingCount;
  }
  
  public function setRatingHistogram($ratingHistogram)
  {
    $this->ratingHistogram = $ratingHistogram;
  }
  
  public function getRatingHistogram()
  {
    return $this->ratingHistogram;
  }
}


class_alias(GoogleCloudRetailV2Rating::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2Rating');
