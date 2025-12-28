<?php


namespace Google\Service\Firestore;

class FieldReference extends \Google\Model
{
  
  public $fieldPath;

  
  public function setFieldPath($fieldPath)
  {
    $this->fieldPath = $fieldPath;
  }
  
  public function getFieldPath()
  {
    return $this->fieldPath;
  }
}


class_alias(FieldReference::class, 'Google_Service_Firestore_FieldReference');
