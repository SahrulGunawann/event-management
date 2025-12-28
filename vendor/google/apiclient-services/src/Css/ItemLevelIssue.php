<?php


namespace Google\Service\Css;

class ItemLevelIssue extends \Google\Collection
{
  protected $collection_key = 'applicableCountries';
  
  public $applicableCountries;
  
  public $attribute;
  
  public $code;
  
  public $description;
  
  public $destination;
  
  public $detail;
  
  public $documentation;
  
  public $resolution;
  
  public $servability;

  
  public function setApplicableCountries($applicableCountries)
  {
    $this->applicableCountries = $applicableCountries;
  }
  
  public function getApplicableCountries()
  {
    return $this->applicableCountries;
  }
  
  public function setAttribute($attribute)
  {
    $this->attribute = $attribute;
  }
  
  public function getAttribute()
  {
    return $this->attribute;
  }
  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDestination($destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
  
  public function setDetail($detail)
  {
    $this->detail = $detail;
  }
  
  public function getDetail()
  {
    return $this->detail;
  }
  
  public function setDocumentation($documentation)
  {
    $this->documentation = $documentation;
  }
  
  public function getDocumentation()
  {
    return $this->documentation;
  }
  
  public function setResolution($resolution)
  {
    $this->resolution = $resolution;
  }
  
  public function getResolution()
  {
    return $this->resolution;
  }
  
  public function setServability($servability)
  {
    $this->servability = $servability;
  }
  
  public function getServability()
  {
    return $this->servability;
  }
}


class_alias(ItemLevelIssue::class, 'Google_Service_Css_ItemLevelIssue');
