<?php


namespace Google\Service\ShoppingContent;

class RecommendationDescription extends \Google\Model
{
  
  public const TYPE_DESCRIPTION_TYPE_UNSPECIFIED = 'DESCRIPTION_TYPE_UNSPECIFIED';
  
  public const TYPE_SHORT = 'SHORT';
  
  public const TYPE_LONG = 'LONG';
  
  public $text;
  
  public $type;

  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(RecommendationDescription::class, 'Google_Service_ShoppingContent_RecommendationDescription');
