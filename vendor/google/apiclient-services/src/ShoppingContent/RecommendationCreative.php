<?php


namespace Google\Service\ShoppingContent;

class RecommendationCreative extends \Google\Model
{
  
  public const TYPE_CREATIVE_TYPE_UNSPECIFIED = 'CREATIVE_TYPE_UNSPECIFIED';
  
  public const TYPE_VIDEO = 'VIDEO';
  
  public const TYPE_PHOTO = 'PHOTO';
  
  public $type;
  
  public $uri;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(RecommendationCreative::class, 'Google_Service_ShoppingContent_RecommendationCreative');
