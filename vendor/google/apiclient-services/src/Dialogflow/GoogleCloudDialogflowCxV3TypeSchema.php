<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3TypeSchema extends \Google\Model
{
  protected $inlineSchemaType = GoogleCloudDialogflowCxV3InlineSchema::class;
  protected $inlineSchemaDataType = '';
  protected $schemaReferenceType = GoogleCloudDialogflowCxV3TypeSchemaSchemaReference::class;
  protected $schemaReferenceDataType = '';

  
  public function setInlineSchema(GoogleCloudDialogflowCxV3InlineSchema $inlineSchema)
  {
    $this->inlineSchema = $inlineSchema;
  }
  
  public function getInlineSchema()
  {
    return $this->inlineSchema;
  }
  
  public function setSchemaReference(GoogleCloudDialogflowCxV3TypeSchemaSchemaReference $schemaReference)
  {
    $this->schemaReference = $schemaReference;
  }
  
  public function getSchemaReference()
  {
    return $this->schemaReference;
  }
}


class_alias(GoogleCloudDialogflowCxV3TypeSchema::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3TypeSchema');
