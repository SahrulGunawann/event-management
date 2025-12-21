<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1TextInput extends \Google\Model
{
  protected $contextType = GoogleCloudDiscoveryengineV1ConversationContext::class;
  protected $contextDataType = '';
  
  public $input;

  
  public function setContext(GoogleCloudDiscoveryengineV1ConversationContext $context)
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


class_alias(GoogleCloudDiscoveryengineV1TextInput::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1TextInput');
