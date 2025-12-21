<?php


namespace Google\Service\Script;

class Operation extends \Google\Model
{
  
  public $done;
  protected $errorType = Status::class;
  protected $errorDataType = '';
  
  public $response;

  
  public function setDone($done)
  {
    $this->done = $done;
  }
  
  public function getDone()
  {
    return $this->done;
  }
  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setResponse($response)
  {
    $this->response = $response;
  }
  
  public function getResponse()
  {
    return $this->response;
  }
}


class_alias(Operation::class, 'Google_Service_Script_Operation');
