<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1Carousel extends \Google\Collection
{
  protected $collection_key = 'carouselCards';
  protected $carouselCardsType = GoogleAppsCardV1CarouselCard::class;
  protected $carouselCardsDataType = 'array';

  
  public function setCarouselCards($carouselCards)
  {
    $this->carouselCards = $carouselCards;
  }
  
  public function getCarouselCards()
  {
    return $this->carouselCards;
  }
}


class_alias(GoogleAppsCardV1Carousel::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1Carousel');
