<?php


namespace Google\Service\Dfareporting;

class CustomValueField extends \Google\Model
{
  
  public $fieldId;
  
  public $requestKey;

  
  public function setFieldId($fieldId)
  {
    $this->fieldId = $fieldId;
  }
  
  public function getFieldId()
  {
    return $this->fieldId;
  }
  
  public function setRequestKey($requestKey)
  {
    $this->requestKey = $requestKey;
  }
  
  public function getRequestKey()
  {
    return $this->requestKey;
  }
}


class_alias(CustomValueField::class, 'Google_Service_Dfareporting_CustomValueField');
