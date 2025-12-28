<?php


namespace Google\Service\Integrations;

class IoCloudeventsV1CloudEvent extends \Google\Model
{
  protected $attributesType = IoCloudeventsV1CloudEventCloudEventAttributeValue::class;
  protected $attributesDataType = 'map';
  
  public $binaryData;
  
  public $id;
  
  public $protoData;
  
  public $source;
  
  public $specVersion;
  
  public $textData;
  
  public $type;

  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setBinaryData($binaryData)
  {
    $this->binaryData = $binaryData;
  }
  
  public function getBinaryData()
  {
    return $this->binaryData;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setProtoData($protoData)
  {
    $this->protoData = $protoData;
  }
  
  public function getProtoData()
  {
    return $this->protoData;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setSpecVersion($specVersion)
  {
    $this->specVersion = $specVersion;
  }
  
  public function getSpecVersion()
  {
    return $this->specVersion;
  }
  
  public function setTextData($textData)
  {
    $this->textData = $textData;
  }
  
  public function getTextData()
  {
    return $this->textData;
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


class_alias(IoCloudeventsV1CloudEvent::class, 'Google_Service_Integrations_IoCloudeventsV1CloudEvent');
