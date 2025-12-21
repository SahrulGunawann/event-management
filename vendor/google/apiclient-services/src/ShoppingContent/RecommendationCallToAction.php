<?php


namespace Google\Service\ShoppingContent;

class RecommendationCallToAction extends \Google\Model
{
  
  public $intent;
  
  public $localizedText;
  
  public $uri;

  
  public function setIntent($intent)
  {
    $this->intent = $intent;
  }
  
  public function getIntent()
  {
    return $this->intent;
  }
  
  public function setLocalizedText($localizedText)
  {
    $this->localizedText = $localizedText;
  }
  
  public function getLocalizedText()
  {
    return $this->localizedText;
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


class_alias(RecommendationCallToAction::class, 'Google_Service_ShoppingContent_RecommendationCallToAction');
