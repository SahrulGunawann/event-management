<?php


namespace Google\Service\CertificateAuthorityService;

class AttributeTypeAndValue extends \Google\Model
{
  
  public const TYPE_ATTRIBUTE_TYPE_UNSPECIFIED = 'ATTRIBUTE_TYPE_UNSPECIFIED';
  
  public const TYPE_COMMON_NAME = 'COMMON_NAME';
  
  public const TYPE_COUNTRY_CODE = 'COUNTRY_CODE';
  
  public const TYPE_ORGANIZATION = 'ORGANIZATION';
  
  public const TYPE_ORGANIZATIONAL_UNIT = 'ORGANIZATIONAL_UNIT';
  
  public const TYPE_LOCALITY = 'LOCALITY';
  
  public const TYPE_PROVINCE = 'PROVINCE';
  
  public const TYPE_STREET_ADDRESS = 'STREET_ADDRESS';
  
  public const TYPE_POSTAL_CODE = 'POSTAL_CODE';
  protected $objectIdType = ObjectId::class;
  protected $objectIdDataType = '';
  
  public $type;
  
  public $value;

  
  public function setObjectId(ObjectId $objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(AttributeTypeAndValue::class, 'Google_Service_CertificateAuthorityService_AttributeTypeAndValue');
