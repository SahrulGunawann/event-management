<?php


namespace Google\Service\Eventarc;

class FilteringAttribute extends \Google\Model
{
  
  public $attribute;
  
  public $description;
  
  public $pathPatternSupported;
  
  public $required;

  
  public function setAttribute($attribute)
  {
    $this->attribute = $attribute;
  }
  
  public function getAttribute()
  {
    return $this->attribute;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setPathPatternSupported($pathPatternSupported)
  {
    $this->pathPatternSupported = $pathPatternSupported;
  }
  
  public function getPathPatternSupported()
  {
    return $this->pathPatternSupported;
  }
  
  public function setRequired($required)
  {
    $this->required = $required;
  }
  
  public function getRequired()
  {
    return $this->required;
  }
}


class_alias(FilteringAttribute::class, 'Google_Service_Eventarc_FilteringAttribute');
