<?php


namespace Google\Service\CloudTrace;

class Link extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_CHILD_LINKED_SPAN = 'CHILD_LINKED_SPAN';
  
  public const TYPE_PARENT_LINKED_SPAN = 'PARENT_LINKED_SPAN';
  protected $attributesType = Attributes::class;
  protected $attributesDataType = '';
  
  public $spanId;
  
  public $traceId;
  
  public $type;

  
  public function setAttributes(Attributes $attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setSpanId($spanId)
  {
    $this->spanId = $spanId;
  }
  
  public function getSpanId()
  {
    return $this->spanId;
  }
  
  public function setTraceId($traceId)
  {
    $this->traceId = $traceId;
  }
  
  public function getTraceId()
  {
    return $this->traceId;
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


class_alias(Link::class, 'Google_Service_CloudTrace_Link');
