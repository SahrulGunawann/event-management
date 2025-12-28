<?php


namespace Google\Service\Datastream;

class ValidationResult extends \Google\Collection
{
  protected $collection_key = 'validations';
  protected $validationsType = Validation::class;
  protected $validationsDataType = 'array';

  
  public function setValidations($validations)
  {
    $this->validations = $validations;
  }
  
  public function getValidations()
  {
    return $this->validations;
  }
}


class_alias(ValidationResult::class, 'Google_Service_Datastream_ValidationResult');
