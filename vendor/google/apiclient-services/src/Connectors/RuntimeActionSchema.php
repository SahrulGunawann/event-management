<?php


namespace Google\Service\Connectors;

class RuntimeActionSchema extends \Google\Collection
{
  protected $collection_key = 'resultMetadata';
  
  public $action;
  protected $inputParametersType = InputParameter::class;
  protected $inputParametersDataType = 'array';
  protected $resultMetadataType = ResultMetadata::class;
  protected $resultMetadataDataType = 'array';

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setInputParameters($inputParameters)
  {
    $this->inputParameters = $inputParameters;
  }
  
  public function getInputParameters()
  {
    return $this->inputParameters;
  }
  
  public function setResultMetadata($resultMetadata)
  {
    $this->resultMetadata = $resultMetadata;
  }
  
  public function getResultMetadata()
  {
    return $this->resultMetadata;
  }
}


class_alias(RuntimeActionSchema::class, 'Google_Service_Connectors_RuntimeActionSchema');
