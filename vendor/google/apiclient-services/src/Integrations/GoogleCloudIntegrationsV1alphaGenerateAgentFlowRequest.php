<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaGenerateAgentFlowRequest extends \Google\Model
{
  
  public $creator;
  
  public $description;
  
  public $displayName;
  
  public $intent;

  
  public function setCreator($creator)
  {
    $this->creator = $creator;
  }
  
  public function getCreator()
  {
    return $this->creator;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setIntent($intent)
  {
    $this->intent = $intent;
  }
  
  public function getIntent()
  {
    return $this->intent;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaGenerateAgentFlowRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaGenerateAgentFlowRequest');
