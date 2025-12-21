<?php


namespace Google\Service\PeopleService;

class PersonResponse extends \Google\Model
{
  
  public $httpStatusCode;
  protected $personType = Person::class;
  protected $personDataType = '';
  
  public $requestedResourceName;
  protected $statusType = Status::class;
  protected $statusDataType = '';

  
  public function setHttpStatusCode($httpStatusCode)
  {
    $this->httpStatusCode = $httpStatusCode;
  }
  
  public function getHttpStatusCode()
  {
    return $this->httpStatusCode;
  }
  
  public function setPerson(Person $person)
  {
    $this->person = $person;
  }
  
  public function getPerson()
  {
    return $this->person;
  }
  
  public function setRequestedResourceName($requestedResourceName)
  {
    $this->requestedResourceName = $requestedResourceName;
  }
  
  public function getRequestedResourceName()
  {
    return $this->requestedResourceName;
  }
  
  public function setStatus(Status $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(PersonResponse::class, 'Google_Service_PeopleService_PersonResponse');
