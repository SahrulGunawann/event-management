<?php


namespace Google\Service\Dataproc;

class TemplateParameter extends \Google\Collection
{
  protected $collection_key = 'fields';
  
  public $description;
  
  public $fields;
  
  public $name;
  protected $validationType = ParameterValidation::class;
  protected $validationDataType = '';

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setValidation(ParameterValidation $validation)
  {
    $this->validation = $validation;
  }
  
  public function getValidation()
  {
    return $this->validation;
  }
}


class_alias(TemplateParameter::class, 'Google_Service_Dataproc_TemplateParameter');
