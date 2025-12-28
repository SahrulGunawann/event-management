<?php


namespace Google\Service\Spanner;

class UpdateDatabaseDdlRequest extends \Google\Collection
{
  protected $collection_key = 'statements';
  
  public $operationId;
  
  public $protoDescriptors;
  
  public $statements;

  
  public function setOperationId($operationId)
  {
    $this->operationId = $operationId;
  }
  
  public function getOperationId()
  {
    return $this->operationId;
  }
  
  public function setProtoDescriptors($protoDescriptors)
  {
    $this->protoDescriptors = $protoDescriptors;
  }
  
  public function getProtoDescriptors()
  {
    return $this->protoDescriptors;
  }
  
  public function setStatements($statements)
  {
    $this->statements = $statements;
  }
  
  public function getStatements()
  {
    return $this->statements;
  }
}


class_alias(UpdateDatabaseDdlRequest::class, 'Google_Service_Spanner_UpdateDatabaseDdlRequest');
