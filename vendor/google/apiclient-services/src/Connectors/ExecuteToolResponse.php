<?php


namespace Google\Service\Connectors;

class ExecuteToolResponse extends \Google\Model
{
  
  public $metadata;
  
  public $result;

  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setResult($result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
}


class_alias(ExecuteToolResponse::class, 'Google_Service_Connectors_ExecuteToolResponse');
