<?php


namespace Google\Service\Datastream;

class SalesforceObjectIdentifier extends \Google\Model
{
  
  public $objectName;

  
  public function setObjectName($objectName)
  {
    $this->objectName = $objectName;
  }
  
  public function getObjectName()
  {
    return $this->objectName;
  }
}


class_alias(SalesforceObjectIdentifier::class, 'Google_Service_Datastream_SalesforceObjectIdentifier');
