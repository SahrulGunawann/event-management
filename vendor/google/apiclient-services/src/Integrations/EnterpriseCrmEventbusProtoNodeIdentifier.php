<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoNodeIdentifier extends \Google\Model
{
  public const ELEMENT_TYPE_UNKNOWN_TYPE = 'UNKNOWN_TYPE';
  public const ELEMENT_TYPE_TASK_CONFIG = 'TASK_CONFIG';
  public const ELEMENT_TYPE_TRIGGER_CONFIG = 'TRIGGER_CONFIG';
  
  public $elementIdentifier;
  
  public $elementType;

  
  public function setElementIdentifier($elementIdentifier)
  {
    $this->elementIdentifier = $elementIdentifier;
  }
  
  public function getElementIdentifier()
  {
    return $this->elementIdentifier;
  }
  
  public function setElementType($elementType)
  {
    $this->elementType = $elementType;
  }
  
  public function getElementType()
  {
    return $this->elementType;
  }
}


class_alias(EnterpriseCrmEventbusProtoNodeIdentifier::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoNodeIdentifier');
