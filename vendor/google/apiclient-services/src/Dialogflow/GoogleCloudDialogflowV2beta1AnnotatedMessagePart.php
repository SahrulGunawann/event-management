<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1AnnotatedMessagePart extends \Google\Model
{
  
  public $entityType;
  
  public $formattedValue;
  
  public $text;

  
  public function setEntityType($entityType)
  {
    $this->entityType = $entityType;
  }
  
  public function getEntityType()
  {
    return $this->entityType;
  }
  
  public function setFormattedValue($formattedValue)
  {
    $this->formattedValue = $formattedValue;
  }
  
  public function getFormattedValue()
  {
    return $this->formattedValue;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleCloudDialogflowV2beta1AnnotatedMessagePart::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1AnnotatedMessagePart');
