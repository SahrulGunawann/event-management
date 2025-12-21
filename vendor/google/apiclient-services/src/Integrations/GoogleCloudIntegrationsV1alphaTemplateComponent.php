<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaTemplateComponent extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_TRIGGER = 'TRIGGER';
  
  public const TYPE_TASK = 'TASK';
  
  public const TYPE_CONNECTOR = 'CONNECTOR';
  
  public $name;
  
  public $type;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaTemplateComponent::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaTemplateComponent');
