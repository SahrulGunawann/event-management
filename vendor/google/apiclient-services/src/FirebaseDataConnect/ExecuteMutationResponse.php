<?php


namespace Google\Service\FirebaseDataConnect;

class ExecuteMutationResponse extends \Google\Collection
{
  protected $collection_key = 'errors';
  
  public $data;
  protected $errorsType = GraphqlError::class;
  protected $errorsDataType = 'array';

  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
}


class_alias(ExecuteMutationResponse::class, 'Google_Service_FirebaseDataConnect_ExecuteMutationResponse');
