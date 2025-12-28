<?php


namespace Google\Service\Datastream;

class SalesforceField extends \Google\Model
{
  
  public $dataType;
  
  public $name;
  
  public $nillable;

  
  public function setDataType($dataType)
  {
    $this->dataType = $dataType;
  }
  
  public function getDataType()
  {
    return $this->dataType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNillable($nillable)
  {
    $this->nillable = $nillable;
  }
  
  public function getNillable()
  {
    return $this->nillable;
  }
}


class_alias(SalesforceField::class, 'Google_Service_Datastream_SalesforceField');
