<?php


namespace Google\Service\ContainerAnalysis;

class KnowledgeBase extends \Google\Model
{
  
  public $name;
  
  public $url;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(KnowledgeBase::class, 'Google_Service_ContainerAnalysis_KnowledgeBase');
