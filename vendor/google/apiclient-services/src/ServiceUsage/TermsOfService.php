<?php


namespace Google\Service\ServiceUsage;

class TermsOfService extends \Google\Model
{
  
  public $title;
  
  public $uri;

  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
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


class_alias(TermsOfService::class, 'Google_Service_ServiceUsage_TermsOfService');
