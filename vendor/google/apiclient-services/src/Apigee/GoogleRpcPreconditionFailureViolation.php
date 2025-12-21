<?php


namespace Google\Service\Apigee;

class GoogleRpcPreconditionFailureViolation extends \Google\Model
{
  
  public $description;
  
  public $subject;
  
  public $type;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setSubject($subject)
  {
    $this->subject = $subject;
  }
  
  public function getSubject()
  {
    return $this->subject;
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


class_alias(GoogleRpcPreconditionFailureViolation::class, 'Google_Service_Apigee_GoogleRpcPreconditionFailureViolation');
