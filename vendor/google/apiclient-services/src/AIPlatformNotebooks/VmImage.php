<?php


namespace Google\Service\AIPlatformNotebooks;

class VmImage extends \Google\Model
{
  
  public $family;
  
  public $name;
  
  public $project;

  
  public function setFamily($family)
  {
    $this->family = $family;
  }
  
  public function getFamily()
  {
    return $this->family;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProject($project)
  {
    $this->project = $project;
  }
  
  public function getProject()
  {
    return $this->project;
  }
}


class_alias(VmImage::class, 'Google_Service_AIPlatformNotebooks_VmImage');
