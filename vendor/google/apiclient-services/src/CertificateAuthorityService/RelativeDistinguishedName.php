<?php


namespace Google\Service\CertificateAuthorityService;

class RelativeDistinguishedName extends \Google\Collection
{
  protected $collection_key = 'attributes';
  protected $attributesType = AttributeTypeAndValue::class;
  protected $attributesDataType = 'array';

  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
}


class_alias(RelativeDistinguishedName::class, 'Google_Service_CertificateAuthorityService_RelativeDistinguishedName');
