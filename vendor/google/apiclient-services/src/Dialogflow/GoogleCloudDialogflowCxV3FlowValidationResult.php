<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3FlowValidationResult extends \Google\Collection
{
  protected $collection_key = 'validationMessages';
  
  public $name;
  
  public $updateTime;
  protected $validationMessagesType = GoogleCloudDialogflowCxV3ValidationMessage::class;
  protected $validationMessagesDataType = 'array';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setValidationMessages($validationMessages)
  {
    $this->validationMessages = $validationMessages;
  }
  
  public function getValidationMessages()
  {
    return $this->validationMessages;
  }
}


class_alias(GoogleCloudDialogflowCxV3FlowValidationResult::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3FlowValidationResult');
