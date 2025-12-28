<?php


namespace Google\Service\ContainerAnalysis;

class RelatedUrl extends \Google\Model
{
  
  public $label;
  
  public $url;

  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(RelatedUrl::class, 'Google_Service_ContainerAnalysis_RelatedUrl');
