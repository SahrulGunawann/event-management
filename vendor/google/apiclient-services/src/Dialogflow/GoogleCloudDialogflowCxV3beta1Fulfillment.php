<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1Fulfillment extends \Google\Collection
{
  protected $collection_key = 'setParameterActions';
  protected $advancedSettingsType = GoogleCloudDialogflowCxV3beta1AdvancedSettings::class;
  protected $advancedSettingsDataType = '';
  protected $conditionalCasesType = GoogleCloudDialogflowCxV3beta1FulfillmentConditionalCases::class;
  protected $conditionalCasesDataType = 'array';
  
  public $enableGenerativeFallback;
  protected $generatorsType = GoogleCloudDialogflowCxV3beta1FulfillmentGeneratorSettings::class;
  protected $generatorsDataType = 'array';
  protected $messagesType = GoogleCloudDialogflowCxV3beta1ResponseMessage::class;
  protected $messagesDataType = 'array';
  
  public $returnPartialResponses;
  protected $setParameterActionsType = GoogleCloudDialogflowCxV3beta1FulfillmentSetParameterAction::class;
  protected $setParameterActionsDataType = 'array';
  
  public $tag;
  
  public $webhook;

  
  public function setAdvancedSettings(GoogleCloudDialogflowCxV3beta1AdvancedSettings $advancedSettings)
  {
    $this->advancedSettings = $advancedSettings;
  }
  
  public function getAdvancedSettings()
  {
    return $this->advancedSettings;
  }
  
  public function setConditionalCases($conditionalCases)
  {
    $this->conditionalCases = $conditionalCases;
  }
  
  public function getConditionalCases()
  {
    return $this->conditionalCases;
  }
  
  public function setEnableGenerativeFallback($enableGenerativeFallback)
  {
    $this->enableGenerativeFallback = $enableGenerativeFallback;
  }
  
  public function getEnableGenerativeFallback()
  {
    return $this->enableGenerativeFallback;
  }
  
  public function setGenerators($generators)
  {
    $this->generators = $generators;
  }
  
  public function getGenerators()
  {
    return $this->generators;
  }
  
  public function setMessages($messages)
  {
    $this->messages = $messages;
  }
  
  public function getMessages()
  {
    return $this->messages;
  }
  
  public function setReturnPartialResponses($returnPartialResponses)
  {
    $this->returnPartialResponses = $returnPartialResponses;
  }
  
  public function getReturnPartialResponses()
  {
    return $this->returnPartialResponses;
  }
  
  public function setSetParameterActions($setParameterActions)
  {
    $this->setParameterActions = $setParameterActions;
  }
  
  public function getSetParameterActions()
  {
    return $this->setParameterActions;
  }
  
  public function setTag($tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
  
  public function setWebhook($webhook)
  {
    $this->webhook = $webhook;
  }
  
  public function getWebhook()
  {
    return $this->webhook;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1Fulfillment::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1Fulfillment');
