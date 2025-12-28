<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaRuntimeEntitySchema extends \Google\Model
{
  
  public $arrayFieldSchema;
  
  public $entity;
  
  public $fieldSchema;

  
  public function setArrayFieldSchema($arrayFieldSchema)
  {
    $this->arrayFieldSchema = $arrayFieldSchema;
  }
  
  public function getArrayFieldSchema()
  {
    return $this->arrayFieldSchema;
  }
  
  public function setEntity($entity)
  {
    $this->entity = $entity;
  }
  
  public function getEntity()
  {
    return $this->entity;
  }
  
  public function setFieldSchema($fieldSchema)
  {
    $this->fieldSchema = $fieldSchema;
  }
  
  public function getFieldSchema()
  {
    return $this->fieldSchema;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaRuntimeEntitySchema::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaRuntimeEntitySchema');
