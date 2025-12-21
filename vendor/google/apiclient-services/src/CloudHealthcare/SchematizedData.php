<?php


namespace Google\Service\CloudHealthcare;

class SchematizedData extends \Google\Model
{
  
  public $data;
  
  public $error;

  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setError($error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
}


class_alias(SchematizedData::class, 'Google_Service_CloudHealthcare_SchematizedData');
