<?php


namespace Google\Service\FactCheckTools;

class GoogleFactcheckingFactchecktoolsV1alpha1Publisher extends \Google\Model
{
  
  public $name;
  
  public $site;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSite($site)
  {
    $this->site = $site;
  }
  
  public function getSite()
  {
    return $this->site;
  }
}


class_alias(GoogleFactcheckingFactchecktoolsV1alpha1Publisher::class, 'Google_Service_FactCheckTools_GoogleFactcheckingFactchecktoolsV1alpha1Publisher');
