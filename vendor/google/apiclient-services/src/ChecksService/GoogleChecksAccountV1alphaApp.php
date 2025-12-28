<?php


namespace Google\Service\ChecksService;

class GoogleChecksAccountV1alphaApp extends \Google\Model
{
  
  public $name;
  
  public $title;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(GoogleChecksAccountV1alphaApp::class, 'Google_Service_ChecksService_GoogleChecksAccountV1alphaApp');
