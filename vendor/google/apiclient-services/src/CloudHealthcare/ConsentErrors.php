<?php


namespace Google\Service\CloudHealthcare;

class ConsentErrors extends \Google\Model
{
  protected $errorType = Status::class;
  protected $errorDataType = '';
  
  public $name;

  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(ConsentErrors::class, 'Google_Service_CloudHealthcare_ConsentErrors');
