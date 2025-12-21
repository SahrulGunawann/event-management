<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaTextInput extends \Google\Model
{
  protected $contextType = GoogleCloudDiscoveryengineV1betaConversationContext::class;
  protected $contextDataType = '';
  
  public $input;

  
  public function setContext(GoogleCloudDiscoveryengineV1betaConversationContext $context)
  {
    $this->context = $context;
  }
  
  public function getContext()
  {
    return $this->context;
  }
  
  public function setInput($input)
  {
    $this->input = $input;
  }
  
  public function getInput()
  {
    return $this->input;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaTextInput::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaTextInput');
