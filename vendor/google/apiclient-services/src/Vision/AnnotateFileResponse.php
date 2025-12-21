<?php


namespace Google\Service\Vision;

class AnnotateFileResponse extends \Google\Collection
{
  protected $collection_key = 'responses';
  protected $errorType = Status::class;
  protected $errorDataType = '';
  protected $inputConfigType = InputConfig::class;
  protected $inputConfigDataType = '';
  protected $responsesType = AnnotateImageResponse::class;
  protected $responsesDataType = 'array';
  
  public $totalPages;

  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setInputConfig(InputConfig $inputConfig)
  {
    $this->inputConfig = $inputConfig;
  }
  
  public function getInputConfig()
  {
    return $this->inputConfig;
  }
  
  public function setResponses($responses)
  {
    $this->responses = $responses;
  }
  
  public function getResponses()
  {
    return $this->responses;
  }
  
  public function setTotalPages($totalPages)
  {
    $this->totalPages = $totalPages;
  }
  
  public function getTotalPages()
  {
    return $this->totalPages;
  }
}


class_alias(AnnotateFileResponse::class, 'Google_Service_Vision_AnnotateFileResponse');
