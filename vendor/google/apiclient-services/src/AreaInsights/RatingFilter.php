<?php


namespace Google\Service\AreaInsights;

class RatingFilter extends \Google\Model
{
  
  public $maxRating;
  
  public $minRating;

  
  public function setMaxRating($maxRating)
  {
    $this->maxRating = $maxRating;
  }
  
  public function getMaxRating()
  {
    return $this->maxRating;
  }
  
  public function setMinRating($minRating)
  {
    $this->minRating = $minRating;
  }
  
  public function getMinRating()
  {
    return $this->minRating;
  }
}


class_alias(RatingFilter::class, 'Google_Service_AreaInsights_RatingFilter');
