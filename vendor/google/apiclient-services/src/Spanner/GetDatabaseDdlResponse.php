<?php


namespace Google\Service\Spanner;

class GetDatabaseDdlResponse extends \Google\Collection
{
  protected $collection_key = 'statements';
  
  public $protoDescriptors;
  
  public $statements;

  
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


class_alias(GetDatabaseDdlResponse::class, 'Google_Service_Spanner_GetDatabaseDdlResponse');
