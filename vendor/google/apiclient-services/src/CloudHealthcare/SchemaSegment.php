<?php


namespace Google\Service\CloudHealthcare;

class SchemaSegment extends \Google\Model
{
  
  public $maxOccurs;
  
  public $minOccurs;
  
  public $type;

  
  public function setMaxOccurs($maxOccurs)
  {
    $this->maxOccurs = $maxOccurs;
  }
  
  public function getMaxOccurs()
  {
    return $this->maxOccurs;
  }
  
  public function setMinOccurs($minOccurs)
  {
    $this->minOccurs = $minOccurs;
  }
  
  public function getMinOccurs()
  {
    return $this->minOccurs;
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


class_alias(SchemaSegment::class, 'Google_Service_CloudHealthcare_SchemaSegment');
