<?php


namespace Google\Service\ShoppingContent;

class CollectionFeaturedProduct extends \Google\Model
{
  
  public $offerId;
  
  public $x;
  
  public $y;

  
  public function setOfferId($offerId)
  {
    $this->offerId = $offerId;
  }
  
  public function getOfferId()
  {
    return $this->offerId;
  }
  
  public function setX($x)
  {
    $this->x = $x;
  }
  
  public function getX()
  {
    return $this->x;
  }
  
  public function setY($y)
  {
    $this->y = $y;
  }
  
  public function getY()
  {
    return $this->y;
  }
}


class_alias(CollectionFeaturedProduct::class, 'Google_Service_ShoppingContent_CollectionFeaturedProduct');
