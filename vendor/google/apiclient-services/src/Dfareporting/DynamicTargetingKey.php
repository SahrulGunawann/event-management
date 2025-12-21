<?php


namespace Google\Service\Dfareporting;

class DynamicTargetingKey extends \Google\Model
{
  public const OBJECT_TYPE_OBJECT_ADVERTISER = 'OBJECT_ADVERTISER';
  public const OBJECT_TYPE_OBJECT_AD = 'OBJECT_AD';
  public const OBJECT_TYPE_OBJECT_CREATIVE = 'OBJECT_CREATIVE';
  public const OBJECT_TYPE_OBJECT_PLACEMENT = 'OBJECT_PLACEMENT';
  
  public $kind;
  
  public $name;
  
  public $objectId;
  
  public $objectType;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
  
  public function setObjectType($objectType)
  {
    $this->objectType = $objectType;
  }
  
  public function getObjectType()
  {
    return $this->objectType;
  }
}


class_alias(DynamicTargetingKey::class, 'Google_Service_Dfareporting_DynamicTargetingKey');
