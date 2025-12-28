<?php


namespace Google\Service\BigtableAdmin;

class SchemaBundle extends \Google\Model
{
  
  public $etag;
  
  public $name;
  protected $protoSchemaType = ProtoSchema::class;
  protected $protoSchemaDataType = '';

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProtoSchema(ProtoSchema $protoSchema)
  {
    $this->protoSchema = $protoSchema;
  }
  
  public function getProtoSchema()
  {
    return $this->protoSchema;
  }
}


class_alias(SchemaBundle::class, 'Google_Service_BigtableAdmin_SchemaBundle');
