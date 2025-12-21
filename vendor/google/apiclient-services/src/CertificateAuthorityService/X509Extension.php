<?php


namespace Google\Service\CertificateAuthorityService;

class X509Extension extends \Google\Model
{
  
  public $critical;
  protected $objectIdType = ObjectId::class;
  protected $objectIdDataType = '';
  
  public $value;

  
  public function setCritical($critical)
  {
    $this->critical = $critical;
  }
  
  public function getCritical()
  {
    return $this->critical;
  }
  
  public function setObjectId(ObjectId $objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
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


class_alias(X509Extension::class, 'Google_Service_CertificateAuthorityService_X509Extension');
