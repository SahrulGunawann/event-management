<?php


namespace Google\Service\BigtableAdmin;

class ProtoSchema extends \Google\Model
{
  
  public $protoDescriptors;

  
  public function setProtoDescriptors($protoDescriptors)
  {
    $this->protoDescriptors = $protoDescriptors;
  }
  
  public function getProtoDescriptors()
  {
    return $this->protoDescriptors;
  }
}


class_alias(ProtoSchema::class, 'Google_Service_BigtableAdmin_ProtoSchema');
